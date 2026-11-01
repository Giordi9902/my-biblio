# ADR 0001 · Nessun framework, un router leggero

- **Stato**: accettata
- **Data**: 2026-11-01

## Contesto
Il gestionale ha una ventina di pagine e un'API JSON. Deve girare su un hosting PHP economico
(RNF-06) ed essere comprensibile a chi conosce PHP ma non un framework specifico: è anche un
progetto da studiare.

## Decisione
PHP 8.1+ senza framework. Composer per l'autoload PSR-4 e per poche librerie mirate:
`bramus/router` per le rotte e i middleware `before`, `vlucas/phpdotenv`, `phpmailer/phpmailer`,
`monolog/monolog`.

## Alternative
- **Laravel**: ORM, migrazioni, autenticazione, code e test già pronti. Scartato: per un progetto
  di queste dimensioni porta molte convenzioni da imparare prima di vedere come funzionano le cose.
- **Slim**: micro-framework con PSR-7. Vicino alla scelta fatta; scartato per non introdurre
  richieste e risposte PSR-7 in un progetto didattico.
- **PHP senza router** (un file per pagina): è la struttura del vecchio programma, con il
  controllo degli accessi ripetuto in ogni file.

## Conseguenze
- Sessioni, CSRF, validazione e migrazioni vanno scritte a mano: più codice, ma tutto visibile.
- Le regole di accesso stanno in un posto solo, i `before` del router.
- Passare a un framework in futuro significa riscrivere i controller, non il modello dei dati.
