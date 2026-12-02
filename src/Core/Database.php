<?php

declare(strict_types=1);

namespace MyBiblio\Core;

use PDO;

/**
 * Crea una connessione PDO dalla configurazione. Non la conserva: chi la usa la riceve dal
 * costruttore (vedi Container), così nei test si può passare un'altra connessione.
 */
final class Database
{
    public static function daConfig(): PDO
    {
        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
            Config::get('DB_HOST'),
            Config::get('DB_PORT', '3306'),
            Config::get('DB_DATABASE')
        );
        return new PDO($dsn, Config::get('DB_USERNAME'), Config::get('DB_PASSWORD', ''), [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    }
}
