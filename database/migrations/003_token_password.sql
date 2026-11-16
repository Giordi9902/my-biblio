-- 003 · Token per impostare o reimpostare la password con un link a scadenza.
-- Si salva solo l'hash SHA-256 del token: chi legge il database non può usare i link.

CREATE TABLE token_password (
    id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    utente_id  INT UNSIGNED NOT NULL,
    token_hash CHAR(64)     NOT NULL,
    scade_il   DATETIME     NOT NULL,
    usato_il   DATETIME     NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_token_hash (token_hash),
    CONSTRAINT fk_token_utente FOREIGN KEY (utente_id) REFERENCES utenti (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
