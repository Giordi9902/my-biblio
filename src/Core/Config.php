<?php

declare(strict_types=1);

namespace MyBiblio\Core;

use Dotenv\Dotenv;
use RuntimeException;

/**
 * Configurazione letta dalle variabili d'ambiente (ADR 0004).
 */
final class Config
{
    private const OBBLIGATORIE = ['APP_ENV', 'DB_HOST', 'DB_DATABASE', 'DB_USERNAME'];

    public static function carica(string $cartella): void
    {
        if (is_file($cartella . '/.env')) {
            Dotenv::createImmutable($cartella)->load();
        }
        $mancanti = array_filter(self::OBBLIGATORIE, fn (string $k) => self::get($k) === null);
        if ($mancanti !== []) {
            throw new RuntimeException('Configurazione incompleta, mancano: ' . implode(', ', $mancanti));
        }
    }

    public static function get(string $chiave, ?string $predefinito = null): ?string
    {
        $valore = $_ENV[$chiave] ?? $_SERVER[$chiave] ?? getenv($chiave);
        return ($valore === false || $valore === '') ? $predefinito : (string) $valore;
    }

    public static function sviluppo(): bool
    {
        return self::get('APP_ENV') === 'development';
    }
}
