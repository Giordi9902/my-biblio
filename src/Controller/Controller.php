<?php

declare(strict_types=1);

namespace MyBiblio\Controller;

use MyBiblio\Core\View;

/**
 * Base dei controller: risposte HTML, JSON e redirect.
 */
abstract class Controller
{
    /** @param array<string, mixed> $dati */
    protected function render(string $vista, array $dati = [], int $stato = 200): void
    {
        http_response_code($stato);
        echo View::render($vista, $dati);
    }

    protected function json(mixed $dati, int $stato = 200): void
    {
        http_response_code($stato);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($dati, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    }

    protected function redirect(string $url, int $stato = 303): void
    {
        header('Location: ' . $url, true, $stato);
    }
}
