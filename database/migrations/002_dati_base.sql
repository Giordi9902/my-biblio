-- 002 · Valori delle tabelle di lookup che il codice si aspetta di trovare.

INSERT INTO ruoli (id, nome) VALUES (1, 'admin'), (2, 'base');

INSERT INTO ruoli_contributo (nome) VALUES
    ('Autore'), ('Curatore'), ('Traduttore'), ('Illustratore'), ('Prefazione');

INSERT INTO stati_conservazione (nome) VALUES
    ('Nuovo'), ('Buono'), ('Discreto'), ('Rovinato');

INSERT INTO lingue (nome, codice_iso) VALUES
    ('Italiano', 'it'), ('Inglese', 'en'), ('Francese', 'fr'), ('Tedesco', 'de'), ('Spagnolo', 'es');
