# My Biblio

Gestionale per biblioteche in PHP: catalogo di libri e copie fisiche, autori ed editori,
utenti con ruoli e prestiti.

Questo repository accompagna la rassegna **"Costruire il gestionale della mia biblioteca"**
su giorgiodifusco.it: ogni articolo corrisponde a un tag (`fase-01`, `fase-02`, …).

## Stato

Documentazione di progetto in [`docs/`](docs/):
[requisiti](docs/requisiti.md), [casi d'uso](docs/casi-uso.md),
[modello di dominio e classi](docs/modello.md), [database](docs/database.md),
[architettura](docs/architettura.md) e [decisioni (ADR)](docs/adr/).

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

La vecchia versione procedurale è conservata, come riferimento, nel branch `legacy` (con le
credenziali oscurate).
