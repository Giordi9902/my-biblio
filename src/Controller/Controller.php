<?php

declare(strict_types=1);

namespace MyBiblio\Controller;

use MyBiblio\Core\Container;
use MyBiblio\Core\View;

/**
 * Base dei controller: risposte HTML, JSON e redirect.
 */
abstract class Controller
{
    protected readonly Container $app;

    /**
     * bramus/router crea i controller senza argomenti: il container arriva dal composition root
     * (public/index.php). Sotto i controller, repository e servizi ricevono tutto dal costruttore.
     */
    public function __construct(?Container $app = null)
    {
        $this->app = $app ?? Container::app();
    }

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

    /**
     * Il corpo della richiesta: JSON (chiamate fetch) oppure i campi di un form.
     *
     * @return array<string, mixed>
     */
    protected function corpo(): array
    {
        if (str_contains($_SERVER['CONTENT_TYPE'] ?? '', 'application/json')) {
            $dati = json_decode((string) file_get_contents('php://input'), true);
            return is_array($dati) ? $dati : [];
        }
        return $_POST;
    }
}
