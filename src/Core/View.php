<?php

declare(strict_types=1);

namespace MyBiblio\Core;

use RuntimeException;

/**
 * Renderizza una vista di views/ dentro il layout.
 */
final class View
{
    private const CARTELLA = __DIR__ . '/../../views/';

    /** @param array<string, mixed> $dati */
    public static function render(string $vista, array $dati = [], ?string $layout = 'layout/base'): string
    {
        $contenuto = self::includi($vista, $dati);
        if ($layout === null) {
            return $contenuto;
        }
        return self::includi($layout, $dati + ['contenuto' => $contenuto]);
    }

    /** @param array<string, mixed> $dati */
    private static function includi(string $vista, array $dati): string
    {
        $file = self::CARTELLA . $vista . '.php';
        if (!is_file($file)) {
            throw new RuntimeException("Vista inesistente: $vista");
        }
        // La vista gira in una funzione a parte, dove le uniche variabili sono quelle passate:
        // così una variabile della vista può chiamarsi $dati, $vista o $file senza essere oscurata.
        $esegui = static function (string $__file, array $__dati): string {
            extract($__dati, EXTR_SKIP);
            ob_start();
            require $__file;
            return (string) ob_get_clean();
        };
        return $esegui($file, $dati);
    }
}
