<?php

declare(strict_types=1);

namespace MyBiblio\Core;

use PDOException;

/**
 * Traduce gli errori di MySQL più comuni in messaggi per l'utente e codici HTTP.
 */
final class ErroreDb
{
    public const DUPLICATO = 1062;
    public const IN_USO = 1451;
    public const RIFERIMENTO_INESISTENTE = 1452;

    public static function codice(PDOException $e): int
    {
        return (int) ($e->errorInfo[1] ?? 0);
    }

    /** @return array{0: int, 1: string} stato HTTP e messaggio */
    public static function traduci(PDOException $e): array
    {
        return match (self::codice($e)) {
            self::DUPLICATO => [409, 'Esiste già un elemento con questo valore.'],
            self::IN_USO => [409, 'L\'elemento è in uso e non si può eliminare.'],
            self::RIFERIMENTO_INESISTENTE => [400, 'Uno dei valori scelti non esiste più.'],
            default => throw $e,
        };
    }
}
