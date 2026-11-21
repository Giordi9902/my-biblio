<?php

declare(strict_types=1);

namespace MyBiblio\Repository;

final class CopiaRepository extends Repository
{
    /** @param array<string, mixed> $copia codice_inventario, collocazione_id, stato_conservazione_id */
    public static function aggiungi(int $libroId, array $copia): int
    {
        self::pdo()->prepare(
            'INSERT INTO copie (libro_id, codice_inventario, collocazione_id, stato_conservazione_id) VALUES (?, ?, ?, ?)'
        )->execute([$libroId, $copia['codice_inventario'], $copia['collocazione_id'], $copia['stato_conservazione_id']]);
        return (int) self::pdo()->lastInsertId();
    }

    /** Un codice di inventario libero, proposto nel form: INV-0001, INV-0002… */
    public static function prossimoInventario(): string
    {
        $max = self::pdo()->query(
            "SELECT MAX(CAST(SUBSTRING(codice_inventario, 5) AS UNSIGNED)) FROM copie WHERE codice_inventario REGEXP '^INV-[0-9]+$'"
        )->fetchColumn();
        return sprintf('INV-%04d', ((int) $max) + 1);
    }
}
