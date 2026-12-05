# My Biblio

[![CI](https://github.com/Giordi9902/my-biblio/actions/workflows/ci.yml/badge.svg)](https://github.com/Giordi9902/my-biblio/actions/workflows/ci.yml)

Gestionale per biblioteche in PHP: catalogo di libri e copie fisiche, autori ed editori,
utenti con ruoli e prestiti.

Questo repository accompagna la rassegna **"Costruire il gestionale della mia biblioteca"**
su giorgiodifusco.it: ogni articolo corrisponde a un tag (`fase-01`, `fase-02`, …).

## Stato

Documentazione di progetto in [`docs/`](docs/):
[requisiti](docs/requisiti.md), [casi d'uso](docs/casi-uso.md),
[modello di dominio e classi](docs/modello.md), [database](docs/database.md),
[architettura](docs/architettura.md), [decisioni (ADR)](docs/adr/),
[flusso di lavoro](docs/flusso-di-lavoro.md), [deploy](docs/deploy.md) e [retrospettiva](docs/retrospettiva.md).
Novità di ogni versione in [`CHANGELOG.md`](CHANGELOG.md).

## Avvio con Docker

```bash
cp .env.example .env     # imposta almeno DB_PASSWORD
docker compose up -d --build                     # http://localhost:8080
docker compose exec app php bin/crea-admin.php tu@esempio.it Nome Cognome
```

Per il deploy in produzione (HTTPS, backup, hosting condiviso) vedi [`docs/deploy.md`](docs/deploy.md).

## Avvio in sviluppo

Servono PHP 8.1+ con `pdo_mysql`, Composer e MySQL 8 (o MariaDB 10.6+).

```bash
composer install
cp .env.example .env     # e imposta le credenziali del database
php bin/migrate.php      # crea o aggiorna le tabelle
mysql biblio < database/demo.sql   # facoltativo: dati di esempio
php bin/crea-admin.php tu@esempio.it Nome Cognome   # stampa il link per la password
bin/serve                # http://localhost:8000
```

## Test e analisi statica

I test di integrazione usano un database dedicato che deve finire con `_test` (lo svuotano):

```bash
mysql -e "CREATE DATABASE biblio_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
DB_PASSWORD=... composer test          # PHPUnit: unit + integrazione
composer test -- --testsuite unit      # solo i test che non usano il database
composer analisi                       # PHPStan, livello 6
```

La vecchia versione procedurale è conservata, come riferimento, nel branch `legacy` (con le
credenziali oscurate).

## Licenza

MIT, vedi [`LICENSE`](LICENSE).
