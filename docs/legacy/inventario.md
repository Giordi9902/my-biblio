# Inventario della versione procedurale

Fotografia della vecchia versione (cartella `old/`, ultime modifiche aprile 2026),
conservata nel branch `legacy`.

| Misura | Valore |
|---|---|
| File PHP del gestionale | 128 |
| Righe PHP | circa 12 100 |
| Tabelle nello schema | 109 (InnoDB, 79 vincoli FOREIGN KEY) |
| File con la password del database scritta in chiaro | 2 |
| Script che aprono la connessione per conto loro invece di usare `dbconnect()` | 4 |
| File che usano la funzione condivisa `dbconnect()` | 45 |
| Copie di file usate come "versioni" (`-old`, `-oldest`, `(1)`, `2`…) | 14 |
| Script nella cartella `Prestiti/` | 0 |

## Problemi principali

1. Credenziali del database scritte nel codice, e connessioni aperte in più punti.
2. Query costruite concatenando l'input (`'$Titolo'`), con escape applicato solo in alcuni punti.
3. Pagine che mescolano connessione, query, logica e HTML.
4. Transazioni gestite a mano, con un errore che può andare perso (`$errore` sovrascritto nel ciclo).
5. Storia del progetto affidata alle copie dei file invece che a un sistema di versionamento.
6. Prestiti mai implementati; nello schema il prestito punta al libro, non alla copia.
7. Password degli utenti confrontate in chiaro nella query di login.

## Cosa si salva

Il modello dei dati: classificazione Dewey, codici multipli per libro (ISBN-10, ISBN-13, EAN…),
collane, riviste e fascicoli, biblioteche e collocazioni.
