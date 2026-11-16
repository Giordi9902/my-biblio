<?php

declare(strict_types=1);

namespace MyBiblio\Repository;

/**
 * Token monouso per impostare la password. Nel database c'è solo l'hash.
 */
final class TokenRepository extends Repository
{
    public static function crea(int $utenteId, string $durata = '+48 hours'): string
    {
        $token = bin2hex(random_bytes(32));
        self::pdo()->prepare('INSERT INTO token_password (utente_id, token_hash, scade_il) VALUES (?, ?, ?)')
            ->execute([$utenteId, hash('sha256', $token), date('Y-m-d H:i:s', (int) strtotime($durata))]);
        return $token;
    }

    /** L'id dell'utente se il token esiste, non è scaduto e non è stato usato. */
    public static function utenteValido(string $token): ?int
    {
        $st = self::pdo()->prepare(
            'SELECT utente_id FROM token_password WHERE token_hash = ? AND usato_il IS NULL AND scade_il > NOW()'
        );
        $st->execute([hash('sha256', $token)]);
        $id = $st->fetchColumn();
        return $id === false ? null : (int) $id;
    }

    public static function consuma(string $token): void
    {
        self::pdo()->prepare('UPDATE token_password SET usato_il = NOW() WHERE token_hash = ?')
            ->execute([hash('sha256', $token)]);
    }
}
