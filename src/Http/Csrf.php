<?php

declare(strict_types=1);

namespace MyBiblio\Http;

/**
 * Protezione CSRF con un token per sessione (synchronizer token).
 * I form lo mandano nel campo _csrf, le chiamate fetch nell'header X-CSRF-Token.
 */
final class Csrf
{
    public static function token(): string
    {
        return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    }

    public static function campo(): string
    {
        return '<input type="hidden" name="_csrf" value="' . e(self::token()) . '">';
    }

    public static function valido(?string $inviato): bool
    {
        return is_string($inviato) && isset($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $inviato);
    }

    /** Middleware per i metodi che modificano dati. */
    public static function middleware(): callable
    {
        return static function (): void {
            $inviato = $_POST['_csrf'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? null;
            if (!self::valido($inviato)) {
                Risposta::errore(419, 'La sessione è scaduta o la richiesta non è valida. Ricarica la pagina e riprova.');
                exit;
            }
        };
    }
}
