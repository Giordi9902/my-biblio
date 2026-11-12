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
}
