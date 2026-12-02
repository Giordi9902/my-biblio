<?php

declare(strict_types=1);

namespace MyBiblio\Repository;

final class CopiaRepository extends Repository
{
    /** @param array<string, mixed> $copia codice_inventario, collocazione_id, stato_conservazione_id */
    public function aggiungi(int $libroId, array $copia): int
    {
        $this->pdo->prepare(
            'INSERT INTO copie (libro_id, codice_inventario, collocazione_id, stato_conservazione_id) VALUES (?, ?, ?, ?)'
        )->execute([$libroId, $copia['codice_inventario'], $copia['collocazione_id'], $copia['stato_conservazione_id']]);
        return (int) $this->pdo->lastInsertId();
    }

    /** Un codice di inventario libero, proposto nel form: INV-0001, INV-0002… */
    public function prossimoInventario(): string
    {
        $max = $this->pdo->query(
            "SELECT MAX(CAST(SUBSTRING(codice_inventario, 5) AS UNSIGNED)) FROM copie WHERE codice_inventario REGEXP '^INV-[0-9]+$'"
        )->fetchColumn();
        return sprintf('INV-%04d', ((int) $max) + 1);
    }

    /**
     * Copie disponibili di un libro, oppure cercate per inventario o titolo (form del prestito).
     *
     * @return list<array<string, mixed>>
     */
    public function disponibili(?int $libroId, string $testo = ''): array
    {
        $sql = "SELECT k.id, k.codice_inventario, l.titolo, col.nome AS collocazione
                FROM copie k JOIN libri l ON l.id = k.libro_id JOIN collocazioni col ON col.id = k.collocazione_id
                WHERE k.disponibilita = 'disponibile'";
        $param = [];
        if ($libroId !== null) {
            $sql .= ' AND k.libro_id = ?';
            $param[] = $libroId;
        } else {
            $sql .= ' AND (k.codice_inventario LIKE ? OR l.titolo LIKE ?)';
            $param[] = $param[] = '%' . $testo . '%';
        }
        $st = $this->pdo->prepare($sql . ' ORDER BY l.titolo, k.codice_inventario LIMIT 50');
        $st->execute($param);
        return $st->fetchAll();
    }
}
