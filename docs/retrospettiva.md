# Retrospettiva

Dalla prima riga dei requisiti (`fase-01`, 3 ottobre 2026) alla versione `v1.0.0`
(4 dicembre 2026).

## I numeri

| | |
|---|---|
| Commit su `main` | 69, di cui 10 merge di feature branch |
| Tag | 16 di fase + 3 di release (`v0.1.0`, `v0.5.0`, `v1.0.0`) |
| PHP in `src/` | 37 classi, ~2300 righe |
| Viste | ~580 righe |
| JavaScript nostro | ~450 righe (più Bootstrap, jQuery e DataTables in `public/assets/vendor`) |
| SQL | 4 migrazioni, ~200 righe |
| Test | 41 test (23 unitari, 18 di integrazione), ~590 righe |
| Documentazione | ~950 righe in `docs/` e nei README |

## Le scelte che hanno retto

- **Libro e copia separati** (glossario, fase 02): quasi ogni funzione dipende da questa
  distinzione, dalla disponibilità nel catalogo ai prestiti.
- **Il vincolo sul prestito in corso nel database** (colonna generata `copia_in_corso` con indice
  UNIQUE, fase 05): anche se il codice sbagliasse, due prestiti aperti della stessa copia non
  possono esistere. Un test lo verifica direttamente.
- **Transazioni e `SELECT … FOR UPDATE`** nel servizio dei prestiti (fase 12): il test di
  concorrenza mostra la seconda transazione che aspetta il lock.
- **Le ADR** (fase 06): quando una scelta è stata rimessa in discussione, la motivazione
  era già scritta.

## I prezzi pagati

- **Il singleton `Database`** (fase 08) era la scelta più semplice per partire; alla fase 13
  ha reso i test di integrazione scomodi ed è stato sostituito dalla dependency injection. Il
  refactoring ha toccato tutti i repository e i controller.
- **I controller prendono il container da un punto statico** (`Container::app()`), perché
  bramus/router li crea senza argomenti: è un service locator, confinato al bordo
  dell'applicazione.
- **Le rotte come stringhe** `'Controller@metodo'` non sono verificabili da PHPStan:
  `public/index.php` è escluso dall'analisi.

## Fin dove regge

Pensato per una biblioteca piccola, una sola istanza, decine di utenti.

- **Sessioni su file**: con più istanze dell'applicazione servirebbe un archivio condiviso
  (Redis o il database).
- **DataTables lato client** carica tutte le righe: va bene fino a qualche migliaio; oltre
  serve la paginazione lato server nelle API.
- **Ricerca con `LIKE`**: con un catalogo grande, un indice `FULLTEXT` su titolo e autori.

## Cosa farei diversamente

- Partirei subito con la dependency injection, anche minima, invece del singleton.
- Scriverei i test di integrazione dei prestiti insieme al servizio, non dopo.
- Sceglierei un router che costruisce i controller con un container, o uno che accetta
  callable tipizzati.

## Prossimi passi

- Promemoria via mail per i prestiti in scadenza (cron giornaliero).
- Compilazione automatica della scheda da ISBN (servizio bibliografico esterno).
- Coda di prenotazioni per i libri senza copie disponibili.
- Periodici e materiale multimediale, rimasti fuori dall'ambito (priorità W nei [requisiti](requisiti.md)).
