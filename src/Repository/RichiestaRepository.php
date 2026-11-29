<?php

declare(strict_types=1);

namespace MyBiblio\Repository;

final class RichiestaRepository extends Repository
{
    private const ELENCO = "SELECT r.id, r.stato, r.motivo, r.creata_il, r.gestita_il, r.libro_id, l.titolo,
                                   r.utente_id, CONCAT(u.cognome, ' ', u.nome) AS lettore,
                                   (SELECT COUNT(*) FROM copie k WHERE k.libro_id = r.libro_id
                                                                   AND k.disponibilita = 'disponibile') AS disponibili
                            FROM richieste_prestito r
                            JOIN libri l ON l.id = r.libro_id
                            JOIN utenti u ON u.id = r.utente_id";

    /** @return list<array<string, mixed>> */
    public static function inAttesa(): array
    {
        return self::pdo()->query(self::ELENCO . " WHERE r.stato = 'in_attesa' ORDER BY r.creata_il")->fetchAll();
    }

    /** @return list<array<string, mixed>> richieste in attesa o rifiutate di un lettore (UC-05) */
    public static function perUtente(int $utenteId): array
    {
        $st = self::pdo()->prepare(self::ELENCO . " WHERE r.utente_id = ? AND r.stato IN ('in_attesa', 'rifiutata')
            ORDER BY r.creata_il DESC");
        $st->execute([$utenteId]);
        return $st->fetchAll();
    }

    /** @return array<string, mixed>|null */
    public static function trova(int $id): ?array
    {
        $st = self::pdo()->prepare(self::ELENCO . ' WHERE r.id = ?');
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    public static function contaInAttesa(): int
    {
        return (int) self::pdo()->query("SELECT COUNT(*) FROM richieste_prestito WHERE stato = 'in_attesa'")->fetchColumn();
    }
}
