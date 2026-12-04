# Deploy

```mermaid
flowchart LR
    U[Browser] -->|HTTPS 443| C[caddy<br/>certificato automatico]
    C -->|HTTP| N[web<br/>nginx]
    N -->|/assets| F[(public/)]
    N -->|FastCGI 9000| A[app<br/>PHP-FPM 8.3]
    A -->|3306| D[(db<br/>MySQL 8)]
    D --- V[(volume dati-db)]
```

## Con Docker (consigliato)

Su un server con Docker e Docker Compose, e un dominio che punta al server:

```bash
git clone https://github.com/Giordi9902/my-biblio.git && cd my-biblio
git checkout v1.0.0
cp .env.example .env
#  APP_ENV=production, APP_URL=https://biblioteca.esempio.it
#  DB_PASSWORD con una password lunga e casuale, MAIL_DRIVER=smtp e i dati SMTP
DOMINIO=biblioteca.esempio.it docker compose -f compose.yaml -f compose.prod.yaml up -d --build
docker compose exec app php bin/crea-admin.php tu@esempio.it Nome Cognome
```

- All'avvio il container `app` aspetta MySQL e applica le migrazioni mancanti
  (`docker/entrypoint.sh`); per disattivarlo `MIGRAZIONI_ALL_AVVIO=0`.
- I log dell'applicazione vanno su stderr: `docker compose logs -f app`.
- Aggiornare a una nuova versione: `git fetch --tags && git checkout vX.Y.Z && docker compose ... up -d --build`.

## Su un hosting PHP condiviso

Senza Docker: PHP 8.1+ con `pdo_mysql`, un database MySQL e la possibilità di scegliere la
cartella pubblica del dominio.

1. In locale `composer install --no-dev --classmap-authoritative`, poi si caricano tutti i file
   tranne `.git`, `tests`, `docs`.
2. La **document root** del dominio deve essere `public/`: il resto (`.env`, `src`, `vendor`) non
   deve essere raggiungibile dal web. `public/.htaccess` manda le richieste a `index.php`.
3. `.env` con `APP_ENV=production` e le credenziali del database dell'hosting.
4. `php bin/migrate.php` (da SSH o dal pannello) a ogni aggiornamento.

## Segreti

- Le credenziali stanno solo nel `.env` del server (o nelle variabili d'ambiente): mai nel
  repository. Nel repository c'è `.env.example` con valori fittizi.
- Se un segreto finisce per errore in un commit, va considerato compromesso anche se il commit
  viene cancellato: prima si **cambia la password** (database, SMTP), poi si ripulisce la storia
  con `git filter-repo --invert-paths --path .env` e si forza il push, avvisando chi ha clonato.

## Backup

`bin/backup.sh` fa un `mysqldump` compresso in `var/backup` e cancella quelli più vecchi di 14
giorni. Con cron, ogni notte alle 3:15:

```cron
15 3 * * *  /srv/my-biblio/bin/backup.sh >> /srv/my-biblio/var/log/backup.log 2>&1
```

Un backup vale qualcosa solo se si sa ripristinare: provarlo ogni tanto su un database di prova.

```bash
gunzip -c var/backup/biblio-AAAAMMGG-HHMMSS.sql.gz | docker compose exec -T db sh -c 'mysql -u"$MYSQL_USER" -p"$MYSQL_PASSWORD" "$MYSQL_DATABASE"'
```

## Controlli dopo il deploy

- `https://…/` risponde con il certificato valido; `http://` reindirizza a `https://`.
- `https://…/.env` e `https://…/composer.json` rispondono 404.
- Login, ricerca nel catalogo, un prestito di prova e la sua restituzione.
- `docker compose logs app` non mostra errori.
