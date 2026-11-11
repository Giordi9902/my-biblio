<?php

declare(strict_types=1);

namespace MyBiblio\Core;

use PDO;

/**
 * La connessione al database, creata alla prima richiesta e poi riusata (Singleton).
 */
final class Database
{
    private static ?PDO $pdo = null;

    private function __construct()
    {
    }

    public static function connessione(): PDO
    {
        if (self::$pdo === null) {
            $dsn = sprintf(
                'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
                Config::get('DB_HOST'),
                Config::get('DB_PORT', '3306'),
                Config::get('DB_DATABASE')
            );
            self::$pdo = new PDO($dsn, Config::get('DB_USERNAME'), Config::get('DB_PASSWORD', ''), [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        }
        return self::$pdo;
    }
}
