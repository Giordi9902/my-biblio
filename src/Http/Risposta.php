<?php

declare(strict_types=1);

namespace MyBiblio\Http;

use MyBiblio\Core\View;

/**
 * Risposte di errore coerenti: JSON per le API, una pagina per il resto.
 */
final class Risposta
{
    public static function richiestaApi(): bool
    {
        $uri = rawurldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
        return str_starts_with($uri, '/api/');
    }

    public static function errore(int $stato, string $messaggio): void
    {
        http_response_code($stato);
        if (self::richiestaApi()) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['errore' => $messaggio], JSON_UNESCAPED_UNICODE);
            return;
        }
        echo View::render('errori/errore', ['titolo' => 'Errore ' . $stato, 'stato' => $stato, 'messaggio' => $messaggio]);
    }
}
