<?php

declare(strict_types=1);

namespace MyBiblio\Http;

/**
 * La sessione PHP con impostazioni sicure, l'utente collegato e i messaggi flash.
 */
final class Sessione
{
    public static function avvia(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE || PHP_SAPI === 'cli') {
            return;
        }
        session_name('mybiblio');
        session_set_cookie_params([
            'lifetime' => 0,
            'path'     => '/',
            'secure'   => ($_SERVER['HTTPS'] ?? '') === 'on' || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();
    }

    /** @param array<string, mixed> $utente riga di UtenteRepository */
    public static function accedi(array $utente): void
    {
        session_regenerate_id(true); // contro la fissazione della sessione
        $_SESSION['utente'] = [
            'id'    => (int) $utente['id'],
            'nome'  => $utente['nome'],
            'ruolo' => $utente['ruolo'],
        ];
    }

    /**
     * Riallinea la sessione alla riga dell'utente letta dal database a ogni richiesta: un cambio di
     * ruolo vale subito, e un utente disattivato (o cancellato) torna anonimo senza aspettare il logout.
     *
     * @param array<string, mixed>|null $riga riga di UtenteRepository::trova(), null se l'utente non esiste più
     */
    public static function allinea(?array $riga): void
    {
        if (!isset($_SESSION['utente'])) {
            return;
        }
        if ($riga === null || !(bool) $riga['attivo']) {
            unset($_SESSION['utente']);
            if (session_status() === PHP_SESSION_ACTIVE) {
                session_regenerate_id(true); // la vecchia sessione autenticata non vale più
            }
            return;
        }
        $_SESSION['utente']['ruolo'] = $riga['ruolo'];
        $_SESSION['utente']['nome'] = $riga['nome'];
    }

    public static function esci(): void
    {
        $_SESSION = [];
        if (session_status() === PHP_SESSION_ACTIVE) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 3600, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
            session_destroy();
        }
    }

    /** @return array{id: int, nome: string, ruolo: string}|null */
    public static function utente(): ?array
    {
        return $_SESSION['utente'] ?? null;
    }

    public static function idUtente(): ?int
    {
        return self::utente()['id'] ?? null;
    }

    public static function ruolo(): ?string
    {
        return self::utente()['ruolo'] ?? null;
    }

    public static function flash(string $tipo, string $messaggio): void
    {
        $_SESSION['flash'][] = ['tipo' => $tipo, 'messaggio' => $messaggio];
    }

    /** @return list<array{tipo: string, messaggio: string}> */
    public static function prendiFlash(): array
    {
        $f = $_SESSION['flash'] ?? [];
        unset($_SESSION['flash']);
        return $f;
    }
}
