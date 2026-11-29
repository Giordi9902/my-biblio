<?php

declare(strict_types=1);

namespace MyBiblio\Repository;

final class PrestitoRepository extends Repository
{
    private const ELENCO = "SELECT p.id, p.data_inizio, p.scadenza, p.restituito_il, p.copia_id,
                                   k.codice_inventario, l.id AS libro_id, l.titolo,
                                   u.id AS utente_id, CONCAT(u.cognome, ' ', u.nome) AS lettore, u.email,
                                   (p.restituito_il IS NULL AND p.scadenza < CURDATE()) AS scaduto
                            FROM prestiti p
                            JOIN copie k ON k.id = p.copia_id
                            JOIN libri l ON l.id = k.libro_id
                            JOIN utenti u ON u.id = p.utente_id";

    /** @return array{in_corso: int, scaduti: int} */
    public static function conteggiUtente(int $utenteId): array
    {
        $st = self::pdo()->prepare(
            'SELECT COUNT(*) AS in_corso, COALESCE(SUM(scadenza < CURDATE()), 0) AS scaduti
             FROM prestiti WHERE utente_id = ? AND restituito_il IS NULL'
        );
        $st->execute([$utenteId]);
        $r = $st->fetch();
        return ['in_corso' => (int) $r['in_corso'], 'scaduti' => (int) $r['scaduti']];
    }

    /** UC-05: prestiti di un lettore, prima quelli in corso. @return list<array<string, mixed>> */
    public static function perUtente(int $utenteId): array
    {
        $st = self::pdo()->prepare(self::ELENCO . ' WHERE p.utente_id = ?
            ORDER BY p.restituito_il IS NOT NULL, p.scadenza, p.restituito_il DESC');
        $st->execute([$utenteId]);
        return $st->fetchAll();
    }

    /** @return list<array<string, mixed>> */
    public static function inCorso(bool $soloScaduti = false): array
    {
        $sql = self::ELENCO . ' WHERE p.restituito_il IS NULL' . ($soloScaduti ? ' AND p.scadenza < CURDATE()' : '')
            . ' ORDER BY p.scadenza';
        return self::pdo()->query($sql)->fetchAll();
    }

    /** @return array<string, mixed>|null */
    public static function trova(int $id): ?array
    {
        $st = self::pdo()->prepare(self::ELENCO . ' WHERE p.id = ?');
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    public static function contaInCorso(): int
    {
        return (int) self::pdo()->query('SELECT COUNT(*) FROM prestiti WHERE restituito_il IS NULL')->fetchColumn();
    }
}
