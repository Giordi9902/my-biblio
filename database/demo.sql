-- Dati di esempio (inventati) per provare il gestionale in sviluppo. Non usarli in produzione.
--   mysql biblio < database/demo.sql      (dopo php bin/migrate.php)

INSERT INTO editori (nome) VALUES ('Bompiani'), ('Einaudi'), ('Mondadori'), ('Adelphi'), ('Feltrinelli');
INSERT INTO categorie (nome, codice_dewey) VALUES
    ('Narrativa italiana', '853'), ('Narrativa straniera', '823'), ('Saggistica', '001'),
    ('Storia', '900'), ('Ragazzi', '808.068');
INSERT INTO autori (nome, cognome) VALUES
    ('Umberto', 'Eco'), ('Italo', 'Calvino'), ('Elsa', 'Morante'), ('Primo', 'Levi'),
    ('Natalia', 'Ginzburg'), ('Dino', 'Buzzati'), ('Beppe', 'Fenoglio'), ('Gianni', 'Rodari');
INSERT INTO biblioteche (nome, indirizzo) VALUES ('Casa', NULL), ('Studio', NULL);
INSERT INTO collocazioni (biblioteca_id, nome) VALUES
    (1, 'Soggiorno, scaffale A'), (1, 'Soggiorno, scaffale B'), (1, 'Camera, libreria'), (2, 'Scaffale C');

INSERT INTO libri (isbn, titolo, editore_id, categoria_id, lingua_id, anno, pagine) VALUES
    ('9788845292613', 'Il nome della rosa', 1, 1, 1, 1980, 624),
    ('9788804668237', 'Le città invisibili', 3, 1, 1, 1972, 168),
    ('9788806219413', 'La storia', 2, 1, 1, 1974, 720),
    ('9788806219352', 'Se questo è un uomo', 2, 4, 1, 1947, 216),
    ('9788806219505', 'Lessico famigliare', 2, 1, 1, 1963, 248),
    ('9788804667346', 'Il deserto dei Tartari', 3, 1, 1, 1940, 252),
    ('9788806221713', 'Una questione privata', 2, 1, 1, 1963, 208),
    ('9788806222383', 'Favole al telefono', 2, 5, 1, 1962, 184),
    ('9788804668244', 'Il barone rampante', 3, 1, 1, 1957, 288),
    (NULL, 'Il pendolo di Foucault', 1, 1, 1, 1988, 528);
INSERT INTO contributi (libro_id, autore_id, ruolo_id, ordine) VALUES
    (1, 1, 1, 1), (2, 2, 1, 1), (3, 3, 1, 1), (4, 4, 1, 1), (5, 5, 1, 1),
    (6, 6, 1, 1), (7, 7, 1, 1), (8, 8, 1, 1), (9, 2, 1, 1), (10, 1, 1, 1);
INSERT INTO copie (libro_id, codice_inventario, collocazione_id, stato_conservazione_id) VALUES
    (1, 'INV-0012', 1, 2), (1, 'INV-0013', 1, 3), (1, 'INV-0451', 4, 1),
    (2, 'INV-0020', 1, 2), (3, 'INV-0031', 2, 3), (4, 'INV-0040', 2, 2), (4, 'INV-0041', 4, 1),
    (5, 'INV-0050', 3, 2), (6, 'INV-0060', 2, 4), (7, 'INV-0070', 3, 2), (8, 'INV-0080', 3, 1),
    (9, 'INV-0090', 1, 2), (10, 'INV-0100', 4, 2);
