-- 001 · Schema iniziale di My Biblio (MySQL 8 / MariaDB 10.6+, InnoDB, utf8mb4).
-- Le anagrafiche usate da un libro non si possono cancellare (RD-08): ON DELETE RESTRICT.

CREATE TABLE ruoli (
    id   TINYINT UNSIGNED NOT NULL,
    nome VARCHAR(20)      NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_ruoli_nome (nome)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE utenti (
    id             INT UNSIGNED     NOT NULL AUTO_INCREMENT,
    numero_tessera VARCHAR(20)      NOT NULL,
    nome           VARCHAR(50)      NOT NULL,
    cognome        VARCHAR(50)      NOT NULL,
    email          VARCHAR(190)     NOT NULL,
    password_hash  VARCHAR(255)     NULL COMMENT 'NULL finché l''utente non imposta la password',
    ruolo_id       TINYINT UNSIGNED NOT NULL DEFAULT 2,
    attivo         BOOLEAN          NOT NULL DEFAULT TRUE,
    creato_il      TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_utenti_email (email),
    UNIQUE KEY uq_utenti_tessera (numero_tessera),
    CONSTRAINT fk_utenti_ruolo FOREIGN KEY (ruolo_id) REFERENCES ruoli (id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE autori (
    id      INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nome    VARCHAR(80)  NOT NULL,
    cognome VARCHAR(80)  NOT NULL,
    note    TEXT         NULL,
    PRIMARY KEY (id),
    KEY ix_autori_cognome (cognome, nome)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE editori (
    id   INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nome VARCHAR(120) NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_editori_nome (nome)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE categorie (
    id           INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nome         VARCHAR(100) NOT NULL,
    codice_dewey VARCHAR(20)  NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_categorie_nome (nome)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE lingue (
    id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nome       VARCHAR(50)  NOT NULL,
    codice_iso CHAR(2)      NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_lingue_nome (nome),
    UNIQUE KEY uq_lingue_iso (codice_iso)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE ruoli_contributo (
    id   SMALLINT UNSIGNED NOT NULL AUTO_INCREMENT,
    nome VARCHAR(50)       NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_ruoli_contributo_nome (nome)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE stati_conservazione (
    id   TINYINT UNSIGNED NOT NULL AUTO_INCREMENT,
    nome VARCHAR(50)      NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_stati_conservazione_nome (nome)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE libri (
    id           INT UNSIGNED      NOT NULL AUTO_INCREMENT,
    isbn         CHAR(13)          NULL COMMENT 'ISBN-13 normalizzato, senza trattini',
    titolo       VARCHAR(255)      NOT NULL,
    sottotitolo  VARCHAR(255)      NULL,
    editore_id   INT UNSIGNED      NULL,
    categoria_id INT UNSIGNED      NULL,
    lingua_id    INT UNSIGNED      NULL,
    anno         SMALLINT UNSIGNED NULL,
    pagine       SMALLINT UNSIGNED NULL,
    descrizione  TEXT              NULL,
    creato_il    TIMESTAMP         NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_libri_isbn (isbn),
    KEY ix_libri_titolo (titolo),
    CONSTRAINT fk_libri_editore   FOREIGN KEY (editore_id)   REFERENCES editori (id)   ON DELETE RESTRICT,
    CONSTRAINT fk_libri_categoria FOREIGN KEY (categoria_id) REFERENCES categorie (id) ON DELETE RESTRICT,
    CONSTRAINT fk_libri_lingua    FOREIGN KEY (lingua_id)    REFERENCES lingue (id)    ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Classe associativa Libro–Autore, con il ruolo (RD-06: la terna è la chiave primaria).
CREATE TABLE contributi (
    libro_id  INT UNSIGNED      NOT NULL,
    autore_id INT UNSIGNED      NOT NULL,
    ruolo_id  SMALLINT UNSIGNED NOT NULL,
    ordine    TINYINT UNSIGNED  NOT NULL DEFAULT 1,
    PRIMARY KEY (libro_id, autore_id, ruolo_id),
    KEY ix_contributi_autore (autore_id),
    CONSTRAINT fk_contributi_libro  FOREIGN KEY (libro_id)  REFERENCES libri (id)            ON DELETE CASCADE,
    CONSTRAINT fk_contributi_autore FOREIGN KEY (autore_id) REFERENCES autori (id)           ON DELETE RESTRICT,
    CONSTRAINT fk_contributi_ruolo  FOREIGN KEY (ruolo_id)  REFERENCES ruoli_contributo (id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE biblioteche (
    id        INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nome      VARCHAR(100) NOT NULL,
    indirizzo VARCHAR(255) NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_biblioteche_nome (nome)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE collocazioni (
    id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
    biblioteca_id INT UNSIGNED NOT NULL,
    nome          VARCHAR(100) NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_collocazioni_nome (biblioteca_id, nome),
    CONSTRAINT fk_collocazioni_biblioteca FOREIGN KEY (biblioteca_id) REFERENCES biblioteche (id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- La biblioteca di una copia si ricava dalla collocazione (RD-07): nessuna colonna biblioteca_id.
CREATE TABLE copie (
    id                     INT UNSIGNED     NOT NULL AUTO_INCREMENT,
    libro_id               INT UNSIGNED     NOT NULL,
    codice_inventario      VARCHAR(30)      NOT NULL,
    collocazione_id        INT UNSIGNED     NOT NULL,
    stato_conservazione_id TINYINT UNSIGNED NOT NULL,
    disponibilita          ENUM('disponibile', 'in_prestito', 'smarrita', 'ritirata') NOT NULL DEFAULT 'disponibile',
    creato_il              TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_copie_inventario (codice_inventario),
    KEY ix_copie_libro (libro_id, disponibilita),
    CONSTRAINT fk_copie_libro        FOREIGN KEY (libro_id)               REFERENCES libri (id)               ON DELETE CASCADE,
    CONSTRAINT fk_copie_collocazione FOREIGN KEY (collocazione_id)        REFERENCES collocazioni (id)        ON DELETE RESTRICT,
    CONSTRAINT fk_copie_stato        FOREIGN KEY (stato_conservazione_id) REFERENCES stati_conservazione (id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- RD-02: al massimo un prestito in corso per copia. La colonna generata vale copia_id solo per
-- i prestiti in corso (NULL per quelli restituiti) e ha un indice UNIQUE: i NULL non collidono.
CREATE TABLE prestiti (
    id              INT UNSIGNED NOT NULL AUTO_INCREMENT,
    copia_id        INT UNSIGNED NOT NULL,
    utente_id       INT UNSIGNED NOT NULL,
    data_inizio     DATE         NOT NULL,
    scadenza        DATE         NOT NULL,
    restituito_il   DATE         NULL,
    registrato_da   INT UNSIGNED NOT NULL,
    copia_in_corso  INT UNSIGNED AS (IF(restituito_il IS NULL, copia_id, NULL)) STORED,
    PRIMARY KEY (id),
    UNIQUE KEY uq_prestiti_copia_in_corso (copia_in_corso),
    KEY ix_prestiti_utente (utente_id, restituito_il),
    KEY ix_prestiti_scadenza (restituito_il, scadenza),
    CONSTRAINT fk_prestiti_copia  FOREIGN KEY (copia_id)      REFERENCES copie (id)  ON DELETE RESTRICT,
    CONSTRAINT fk_prestiti_utente FOREIGN KEY (utente_id)     REFERENCES utenti (id) ON DELETE RESTRICT,
    CONSTRAINT fk_prestiti_admin  FOREIGN KEY (registrato_da) REFERENCES utenti (id) ON DELETE RESTRICT,
    CONSTRAINT ck_prestiti_date   CHECK (scadenza >= data_inizio AND (restituito_il IS NULL OR restituito_il >= data_inizio))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
