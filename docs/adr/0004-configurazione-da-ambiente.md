# ADR 0004 · Configurazione dalle variabili d'ambiente

- **Stato**: accettata
- **Data**: 2026-11-01

## Decisione
Ogni valore che cambia fra sviluppo e produzione (database, SMTP, URL, modalità debug) è una
variabile d'ambiente. In sviluppo si caricano da un file `.env` che **non** entra nel
repository; nel repository c'è solo `.env.example` con valori fittizi (RNF-02).

## Conseguenze
- Nessun segreto nella storia di git; il deploy imposta le variabili (o il file `.env`) sul server.
- Se una variabile manca l'applicazione si ferma all'avvio con un messaggio chiaro, invece di
  partire con un valore predefinito sbagliato.
