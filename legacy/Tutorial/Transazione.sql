Use Biblioteca;
insert INTO Tutorial (Titolo, Sottotitolo, Sommario,Parte,DataPubblicazione, Numero_Edizione, IdLingua,Numero_Pagine,TipoTutorial) values ('Comportamento Sincrono di PHP con MySql','Un\'analisi comparativa con JavaScript','Questo articolo analizza',1,'2026-02-25',1,1,6,'Cartaceo');
INSERT INTO Autori (Autore) VALUES ('Autore originale');

INSERT INTO AutoriTutorial (IdTutorialKey, IdAutore) VALUES (14, 6380);
