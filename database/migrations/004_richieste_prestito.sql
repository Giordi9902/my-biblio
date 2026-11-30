-- 004 · Richieste di prestito dei lettori (UC-06, UC-11).
-- La richiesta riguarda un libro; la copia la sceglie l'amministratore quando la accetta.

CREATE TABLE richieste_prestito (
    id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    libro_id    INT UNSIGNED NOT NULL,
    utente_id   INT UNSIGNED NOT NULL,
    stato       ENUM('in_attesa', 'accettata', 'rifiutata', 'annullata') NOT NULL DEFAULT 'in_attesa',
    motivo      VARCHAR(255) NULL COMMENT 'Motivo del rifiuto, facoltativo',
    prestito_id INT UNSIGNED NULL,
    creata_il   TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    gestita_il  TIMESTAMP    NULL,
    PRIMARY KEY (id),
    KEY ix_richieste_stato (stato, creata_il),
    KEY ix_richieste_utente (utente_id, stato),
    CONSTRAINT fk_richieste_libro    FOREIGN KEY (libro_id)    REFERENCES libri (id)    ON DELETE CASCADE,
    CONSTRAINT fk_richieste_utente   FOREIGN KEY (utente_id)   REFERENCES utenti (id)   ON DELETE CASCADE,
    CONSTRAINT fk_richieste_prestito FOREIGN KEY (prestito_id) REFERENCES prestiti (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
