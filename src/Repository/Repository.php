<?php

declare(strict_types=1);

namespace MyBiblio\Repository;

use MyBiblio\Core\Database;
use PDO;

abstract class Repository
{
    protected static function pdo(): PDO
    {
        return Database::connessione();
    }
}
