<?php

declare(strict_types=1);

namespace MyBiblio\Repository;

final class UtenteRepository extends Repository
{
    private const CAMPI = 'u.id, u.numero_tessera, u.nome, u.cognome, u.email, u.attivo, u.creato_il, r.nome AS ruolo';

    /** @return array<string, mixed>|null */
    public static function trova(int $id): ?array
    {
        $st = self::pdo()->prepare('SELECT ' . self::CAMPI . ' FROM utenti u JOIN ruoli r ON r.id = u.ruolo_id WHERE u.id = ?');
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    /** Con l'hash della password: solo per il login. @return array<string, mixed>|null */
    public static function perEmail(string $email): ?array
    {
        $st = self::pdo()->prepare(
            'SELECT ' . self::CAMPI . ', u.password_hash FROM utenti u JOIN ruoli r ON r.id = u.ruolo_id WHERE u.email = ?'
        );
        $st->execute([mb_strtolower(trim($email))]);
        return $st->fetch() ?: null;
    }

    /** @return list<array<string, mixed>> */
    public static function elenco(): array
    {
        return self::pdo()->query(
            'SELECT ' . self::CAMPI . ' FROM utenti u JOIN ruoli r ON r.id = u.ruolo_id ORDER BY u.cognome, u.nome'
        )->fetchAll();
    }

    /**
     * Crea un utente. Con $passwordHash null l'utente imposterà la password con un link.
     *
     * @param array{nome: string, cognome: string, email: string} $dati
     */
    public static function crea(array $dati, ?string $passwordHash, string $ruolo = 'base'): int
    {
        $pdo = self::pdo();
        $pdo->beginTransaction();
        try {
            $pdo->prepare(
                "INSERT INTO utenti (numero_tessera, nome, cognome, email, password_hash, ruolo_id)
                 VALUES (LEFT(REPLACE(UUID(), '-', ''), 20), ?, ?, ?, ?, (SELECT id FROM ruoli WHERE nome = ?))"
            )->execute([trim($dati['nome']), trim($dati['cognome']), mb_strtolower(trim($dati['email'])), $passwordHash, $ruolo]);
            $id = (int) $pdo->lastInsertId();
            // La tessera è un numero leggibile ricavato dall'id: T-000042.
            $pdo->prepare('UPDATE utenti SET numero_tessera = ? WHERE id = ?')->execute([sprintf('T-%06d', $id), $id]);
            $pdo->commit();
            return $id;
        } catch (\Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    public static function impostaPassword(int $id, string $passwordHash): void
    {
        self::pdo()->prepare('UPDATE utenti SET password_hash = ? WHERE id = ?')->execute([$passwordHash, $id]);
    }

    public static function aggiorna(int $id, string $ruolo, bool $attivo): void
    {
        self::pdo()->prepare('UPDATE utenti SET ruolo_id = (SELECT id FROM ruoli WHERE nome = ?), attivo = ? WHERE id = ?')
            ->execute([$ruolo, (int) $attivo, $id]);
    }
}
