<?php

declare(strict_types=1);

namespace MyBiblio\Repository;

/**
 * Libri con i loro contributi e le loro copie.
 */
final class LibroRepository extends Repository
{
    /**
     * Catalogo: libri con autori e copie disponibili, filtrati per testo e categoria.
     *
     * @return list<array<string, mixed>>
     */
    public static function cerca(string $testo = '', ?int $categoriaId = null, int $limite = 500): array
    {
        $sql = "SELECT l.id, l.titolo, l.sottotitolo, l.isbn, l.anno, c.nome AS categoria,
                       GROUP_CONCAT(DISTINCT CONCAT(a.nome, ' ', a.cognome)
                                    ORDER BY co.ordine SEPARATOR ', ') AS autori,
                       (SELECT COUNT(*) FROM copie k WHERE k.libro_id = l.id) AS copie,
                       (SELECT COUNT(*) FROM copie k WHERE k.libro_id = l.id
                                                       AND k.disponibilita = 'disponibile') AS disponibili
                FROM libri l
                LEFT JOIN categorie c ON c.id = l.categoria_id
                LEFT JOIN contributi co ON co.libro_id = l.id
                LEFT JOIN autori a ON a.id = co.autore_id
                WHERE 1 = 1";
        $param = [];
        if ($testo !== '') {
            $sql .= " AND (l.titolo LIKE :t1 OR l.isbn = :isbn OR EXISTS (
                         SELECT 1 FROM contributi c2 JOIN autori a2 ON a2.id = c2.autore_id
                         WHERE c2.libro_id = l.id AND CONCAT(a2.nome, ' ', a2.cognome) LIKE :t2))";
            $param['t1'] = $param['t2'] = '%' . $testo . '%';
            $param['isbn'] = preg_replace('/[^0-9X]/i', '', $testo);
        }
        if ($categoriaId !== null) {
            $sql .= ' AND l.categoria_id = :cat';
            $param['cat'] = $categoriaId;
        }
        $sql .= ' GROUP BY l.id ORDER BY l.titolo LIMIT ' . $limite;
        $st = self::pdo()->prepare($sql);
        $st->execute($param);
        return $st->fetchAll();
    }

    /** @return array<string, mixed>|null */
    public static function trova(int $id): ?array
    {
        $st = self::pdo()->prepare(
            'SELECT l.*, e.nome AS editore, c.nome AS categoria, g.nome AS lingua
             FROM libri l
             LEFT JOIN editori e ON e.id = l.editore_id
             LEFT JOIN categorie c ON c.id = l.categoria_id
             LEFT JOIN lingue g ON g.id = l.lingua_id
             WHERE l.id = ?'
        );
        $st->execute([$id]);
        $libro = $st->fetch();
        if ($libro === false) {
            return null;
        }
        $libro['contributi'] = self::contributi($id);
        $libro['copie'] = self::copie($id);
        return $libro;
    }

    /** @return list<array<string, mixed>> */
    public static function contributi(int $libroId): array
    {
        $st = self::pdo()->prepare(
            'SELECT co.autore_id, co.ruolo_id, co.ordine, a.nome, a.cognome, r.nome AS ruolo
             FROM contributi co
             JOIN autori a ON a.id = co.autore_id
             JOIN ruoli_contributo r ON r.id = co.ruolo_id
             WHERE co.libro_id = ? ORDER BY co.ordine, a.cognome'
        );
        $st->execute([$libroId]);
        return $st->fetchAll();
    }

    /** @return list<array<string, mixed>> */
    public static function copie(int $libroId): array
    {
        $st = self::pdo()->prepare(
            'SELECT k.id, k.codice_inventario, k.disponibilita, k.collocazione_id, k.stato_conservazione_id,
                    col.nome AS collocazione, b.nome AS biblioteca, s.nome AS stato
             FROM copie k
             JOIN collocazioni col ON col.id = k.collocazione_id
             JOIN biblioteche b ON b.id = col.biblioteca_id
             JOIN stati_conservazione s ON s.id = k.stato_conservazione_id
             WHERE k.libro_id = ? ORDER BY k.codice_inventario'
        );
        $st->execute([$libroId]);
        return $st->fetchAll();
    }
}
