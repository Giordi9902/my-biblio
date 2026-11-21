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

    public static function idPerIsbn(string $isbn): ?int
    {
        $st = self::pdo()->prepare('SELECT id FROM libri WHERE isbn = ?');
        $st->execute([$isbn]);
        $id = $st->fetchColumn();
        return $id === false ? null : (int) $id;
    }

    /**
     * Inserisce o aggiorna un libro con i suoi contributi e, alla creazione, la prima copia:
     * tutto in una transazione (RNF-04, UC-07 passo 6).
     *
     * @param array<string, mixed>       $libro
     * @param list<array{autore_id: int, ruolo_id: int}> $contributi
     * @param array<string, mixed>|null  $copia
     */
    public static function salva(array $libro, array $contributi, ?array $copia = null, ?int $id = null): int
    {
        $pdo = self::pdo();
        $campi = ['isbn', 'titolo', 'sottotitolo', 'editore_id', 'categoria_id', 'lingua_id', 'anno', 'pagine', 'descrizione'];
        $valori = array_combine($campi, array_map(fn ($c) => $libro[$c] ?? null, $campi));
        $pdo->beginTransaction();
        try {
            if ($id === null) {
                $pdo->prepare('INSERT INTO libri (' . implode(', ', $campi) . ') VALUES (:'
                    . implode(', :', $campi) . ')')->execute($valori);
                $id = (int) $pdo->lastInsertId();
            } else {
                $set = implode(', ', array_map(fn ($c) => "$c = :$c", $campi));
                $pdo->prepare("UPDATE libri SET $set WHERE id = :id")->execute($valori + ['id' => $id]);
                $pdo->prepare('DELETE FROM contributi WHERE libro_id = ?')->execute([$id]);
            }
            $ins = $pdo->prepare('INSERT INTO contributi (libro_id, autore_id, ruolo_id, ordine) VALUES (?, ?, ?, ?)');
            foreach (array_values($contributi) as $i => $c) {
                $ins->execute([$id, $c['autore_id'], $c['ruolo_id'], $i + 1]);
            }
            if ($copia !== null) {
                CopiaRepository::aggiungi($id, $copia);
            }
            $pdo->commit();
            return $id;
        } catch (\Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    /** Elimina il libro e le sue copie, solo se nessuna copia è mai stata prestata. */
    public static function elimina(int $id): bool
    {
        $st = self::pdo()->prepare(
            'SELECT COUNT(*) FROM prestiti p JOIN copie k ON k.id = p.copia_id WHERE k.libro_id = ?'
        );
        $st->execute([$id]);
        if ((int) $st->fetchColumn() > 0) {
            return false;
        }
        self::pdo()->prepare('DELETE FROM libri WHERE id = ?')->execute([$id]);
        return true;
    }

    public static function conta(): int
    {
        return (int) self::pdo()->query('SELECT COUNT(*) FROM libri')->fetchColumn();
    }
}
