<?php

declare(strict_types=1);

namespace MyBiblio\Domain;

/**
 * ISBN: normalizzazione (via trattini e spazi, ISBN-10 convertito in ISBN-13) e verifica
 * della cifra di controllo. Logica pura, senza database.
 */
final class Isbn
{
    /** Restituisce l'ISBN-13 normalizzato, oppure null se il testo non è un ISBN valido. */
    public static function normalizza(string $testo): ?string
    {
        $s = strtoupper((string) preg_replace('/[\s-]/', '', $testo));
        if (preg_match('/^\d{9}[\dX]$/', $s) === 1) {
            return self::valido10($s) ? self::da10a13($s) : null;
        }
        if (preg_match('/^97[89]\d{10}$/', $s) === 1) {
            return self::valido13($s) ? $s : null;
        }
        return null;
    }

    public static function valido13(string $isbn): bool
    {
        if (preg_match('/^\d{13}$/', $isbn) !== 1) {
            return false;
        }
        $somma = 0;
        for ($i = 0; $i < 12; $i++) {
            $somma += (int) $isbn[$i] * ($i % 2 === 0 ? 1 : 3);
        }
        return (10 - $somma % 10) % 10 === (int) $isbn[12];
    }

    public static function valido10(string $isbn): bool
    {
        if (preg_match('/^\d{9}[\dX]$/', $isbn) !== 1) {
            return false;
        }
        $somma = 0;
        for ($i = 0; $i < 10; $i++) {
            $cifra = $isbn[$i] === 'X' ? 10 : (int) $isbn[$i];
            $somma += $cifra * (10 - $i);
        }
        return $somma % 11 === 0;
    }

    private static function da10a13(string $isbn10): string
    {
        $base = '978' . substr($isbn10, 0, 9);
        $somma = 0;
        for ($i = 0; $i < 12; $i++) {
            $somma += (int) $base[$i] * ($i % 2 === 0 ? 1 : 3);
        }
        return $base . (10 - $somma % 10) % 10;
    }
}
