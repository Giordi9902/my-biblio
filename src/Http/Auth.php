<?php

declare(strict_types=1);

namespace MyBiblio\Http;

/**
 * Middleware di autorizzazione per i before() del router: le regole di accesso stanno tutte
 * in public/index.php, i controller non controllano i ruoli.
 */
final class Auth
{
    public static function ruolo(string ...$ruoli): callable
    {
        return static function () use ($ruoli): void {
            $ruolo = Sessione::ruolo();
            if ($ruolo !== null && in_array($ruolo, $ruoli, true)) {
                return;
            }
            if ($ruolo === null && !Risposta::richiestaApi()) {
                $_SESSION['dopo_login'] = $_SERVER['REQUEST_URI'] ?? '/';
                header('Location: /login', true, 303);
            } else {
                Risposta::errore($ruolo === null ? 401 : 403, $ruolo === null
                    ? 'Devi accedere per continuare.'
                    : 'Non hai i permessi per questa pagina.');
            }
            exit;
        };
    }
}
