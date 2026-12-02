<?php

declare(strict_types=1);

namespace MyBiblio\Repository;

use PDO;

/**
 * Base dei repository: ricevono la connessione dal costruttore (dependency injection), così nei
 * test si può passare quella del database di prova.
 */
abstract class Repository
{
    public function __construct(protected readonly PDO $pdo)
    {
    }
}
