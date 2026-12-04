<?php

declare(strict_types=1);

namespace MyBiblio\Controller;

use MyBiblio\Core\Config;
use MyBiblio\Core\Container;
use MyBiblio\Core\ErroreDb;
use MyBiblio\Core\Log;
use MyBiblio\Core\Mailer;
use MyBiblio\Http\Sessione;
use PDOException;

/**
 * UC-03 Registrarsi, UC-04 Accedere, impostazione della password con un link.
 */
final class AuthController extends Controller
{
    public const PASSWORD_MIN = 10;

    public function mostraLogin(): void
    {
        $this->render('auth/login', ['titolo' => 'Accedi', 'email' => '']);
    }

    public function login(): void
    {
        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        // Dopo tre tentativi falliti nella stessa sessione si rallenta (UC-04).
        $falliti = (int) ($_SESSION['login_falliti'] ?? 0);
        if ($falliti >= 3) {
            sleep(min($falliti - 2, 5));
        }

        $utente = $this->app->utenti()->perEmail($email);
        $ok = $utente !== null
            && $utente['attivo']
            && $utente['password_hash'] !== null
            && password_verify($password, $utente['password_hash']);

        if (!$ok) {
            $_SESSION['login_falliti'] = $falliti + 1;
            Log::logger()->warning('Accesso non riuscito', ['email' => $email, 'tentativi' => $falliti + 1]);
            // Stesso messaggio per email inesistente e password sbagliata: non si rivela chi è iscritto.
            $this->render('auth/login', ['titolo' => 'Accedi', 'email' => $email,
                'errore' => 'Email o password non corrette.'], 422);
            return;
        }
        if (password_needs_rehash($utente['password_hash'], PASSWORD_DEFAULT)) {
            $this->app->utenti()->impostaPassword((int) $utente['id'], password_hash($password, PASSWORD_DEFAULT));
        }
        unset($_SESSION['login_falliti']);
        Sessione::accedi($utente);
        Log::logger()->info('Accesso', ['utente' => (int) $utente['id']]);
        $dopo = $_SESSION['dopo_login'] ?? '/';
        unset($_SESSION['dopo_login']);
        $this->redirect(str_starts_with($dopo, '/') && !str_starts_with($dopo, '//') ? $dopo : '/');
    }

    public function logout(): void
    {
        Sessione::esci();
        $this->redirect('/');
    }

    public function mostraRegistrazione(): void
    {
        $this->render('auth/registrazione', ['titolo' => 'Registrati', 'dati' => [], 'errori' => []]);
    }

    public function registra(): void
    {
        $dati = [
            'nome'    => trim((string) ($_POST['nome'] ?? '')),
            'cognome' => trim((string) ($_POST['cognome'] ?? '')),
            'email'   => trim((string) ($_POST['email'] ?? '')),
        ];
        $password = (string) ($_POST['password'] ?? '');
        $errori = self::validaAnagrafica($dati) + self::validaPassword($password, (string) ($_POST['conferma'] ?? ''));

        if ($errori === []) {
            try {
                $id = $this->app->utenti()->crea($dati, password_hash($password, PASSWORD_DEFAULT));
                Sessione::accedi((array) $this->app->utenti()->trova($id));
                Sessione::flash('success', 'Benvenuto! Il tuo account è pronto.');
                $this->redirect('/');
                return;
            } catch (PDOException $e) {
                if (ErroreDb::codice($e) !== ErroreDb::DUPLICATO) {
                    throw $e;
                }
                $errori['email'] = 'Questa email è già registrata. Hai dimenticato la password?';
            }
        }
        $this->render('auth/registrazione', ['titolo' => 'Registrati', 'dati' => $dati, 'errori' => $errori], 422);
    }

    public function mostraImpostaPassword(string $token): void
    {
        if ($this->app->token()->utenteValido($token) === null) {
            $this->render('errori/errore', ['titolo' => 'Link non valido', 'stato' => 410,
                'messaggio' => 'Il link è scaduto o è già stato usato. Chiedine uno nuovo.'], 410);
            return;
        }
        $this->render('auth/imposta-password', ['titolo' => 'Imposta la password', 'token' => $token, 'errori' => []]);
    }

    public function impostaPassword(string $token): void
    {
        $id = $this->app->token()->utenteValido($token);
        if ($id === null) {
            $this->mostraImpostaPassword($token);
            return;
        }
        $password = (string) ($_POST['password'] ?? '');
        $errori = self::validaPassword($password, (string) ($_POST['conferma'] ?? ''));
        if ($errori !== []) {
            $this->render('auth/imposta-password', ['titolo' => 'Imposta la password', 'token' => $token,
                'errori' => $errori], 422);
            return;
        }
        $this->app->utenti()->impostaPassword($id, password_hash($password, PASSWORD_DEFAULT));
        $this->app->token()->consuma($token);
        Sessione::flash('success', 'Password impostata: ora puoi accedere.');
        $this->redirect('/login');
    }

    public function mostraRecupero(): void
    {
        $this->render('auth/recupero', ['titolo' => 'Password dimenticata']);
    }

    public function recupero(): void
    {
        $utente = $this->app->utenti()->perEmail((string) ($_POST['email'] ?? ''));
        if ($utente !== null && $utente['attivo']) {
            self::inviaLink($this->app, (int) $utente['id'], $utente['email'], 'Reimposta la password');
        }
        // Stessa risposta in ogni caso, per non rivelare quali email sono iscritte.
        Sessione::flash('info', 'Se l\'email è registrata, riceverai un link per scegliere una nuova password.');
        $this->redirect('/login');
    }

    /** Manda il link per impostare la password (usato anche dall'amministratore). */
    public static function inviaLink(Container $app, int $utenteId, string $email, string $oggetto): void
    {
        $link = rtrim((string) Config::get('APP_URL', ''), '/') . '/password/' . $app->token()->crea($utenteId);
        Mailer::invia($email, $oggetto, "Ciao,\n\nper scegliere la password apri questo link entro 48 ore:\n$link\n\n"
            . "Se non hai chiesto tu questo messaggio, puoi ignorarlo.");
    }

    /**
     * @param array{nome: string, cognome: string, email: string} $d
     * @return array<string, string>
     */
    public static function validaAnagrafica(array $d): array
    {
        $errori = [];
        foreach (['nome' => 'Il nome', 'cognome' => 'Il cognome'] as $campo => $etichetta) {
            if ($d[$campo] === '' || mb_strlen($d[$campo]) > 50) {
                $errori[$campo] = "$etichetta è obbligatorio (al massimo 50 caratteri).";
            }
        }
        if (!filter_var($d['email'], FILTER_VALIDATE_EMAIL)) {
            $errori['email'] = 'Inserisci un indirizzo email valido.';
        }
        return $errori;
    }

    /** @return array<string, string> */
    public static function validaPassword(string $password, string $conferma): array
    {
        if (mb_strlen($password) < self::PASSWORD_MIN) {
            return ['password' => 'La password deve avere almeno ' . self::PASSWORD_MIN . ' caratteri.'];
        }
        if ($password !== $conferma) {
            return ['conferma' => 'Le due password non coincidono.'];
        }
        return [];
    }
}
