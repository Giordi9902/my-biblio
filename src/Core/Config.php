<?php

declare(strict_types=1);

namespace MyBiblio\Core;

use Dotenv\Dotenv;
use Dotenv\Repository\Adapter\PutenvAdapter;
use Dotenv\Repository\RepositoryBuilder;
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
            // Immutabile e con getenv() fra le fonti: le variabili già presenti nell'ambiente del
            // processo (container, server, CI) hanno la precedenza sul file .env.
            $repository = RepositoryBuilder::createWithDefaultAdapters()->addAdapter(PutenvAdapter::class)->immutable()->make();
            Dotenv::create($repository, $cartella)->load();
        }
        $mancanti = array_filter(self::OBBLIGATORIE, fn (string $k) => self::get($k) === null);
        if ($mancanti !== []) {
            throw new RuntimeException('Configurazione incompleta, mancano: ' . implode(', ', $mancanti));
        }
    }

    public static function get(string $chiave, ?string $predefinito = null): ?string
    {
        $valore = getenv($chiave);
        if ($valore === false) {
            $valore = $_ENV[$chiave] ?? $_SERVER[$chiave] ?? false;
        }
        return ($valore === false || $valore === '') ? $predefinito : (string) $valore;
    }

    public static function sviluppo(): bool
    {
        return self::get('APP_ENV') === 'development';
    }
}
