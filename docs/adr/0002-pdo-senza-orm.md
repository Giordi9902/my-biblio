# ADR 0002 · PDO con query preparate, senza ORM

- **Stato**: accettata
- **Data**: 2026-11-01

## Contesto
Le query del gestionale sono poche ma alcune non banali: il catalogo con autori e disponibilità
aggregate, i prestiti scaduti, i blocchi `SELECT … FOR UPDATE` dei prestiti.

## Decisione
PDO con `ERRMODE_EXCEPTION`, query preparate sempre, `EMULATE_PREPARES` disattivato. L'SQL sta
nei repository (`src/Repository`), uno per aggregato.

## Alternative
- **Doctrine / Eloquent**: mapping automatico e meno SQL ripetitivo; scartati per la curva di
  apprendimento e perché nasconderebbero proprio le transazioni e i lock che il progetto vuole
  mostrare.
- **Query costruite concatenando stringhe**: è il problema principale del vecchio programma
  (SQL injection).

## Conseguenze
- L'SQL è esplicito e ottimizzabile; il prezzo è un po' di codice di mappatura a mano.
- I codici di errore MySQL (1062 duplicato, 1451 in uso) vanno tradotti in risposte HTTP.
