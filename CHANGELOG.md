# Changelog

Formato [Keep a Changelog](https://keepachangelog.com/it/1.1.0/), versioni
[semantiche](https://semver.org/lang/it/).

## [1.0.1] - 2026-12-16

### Corretto
- L'immagine Docker si costruisce di nuovo: lo stadio delle dipendenze di Composer non richiede
  più l'estensione `pdo_mysql`, che viene installata nello stadio di esecuzione.
- I form di registrazione e di nuova password conservano i valori inseriti quando la
  validazione fallisce.
- Una richiesta `PUT`, `PATCH` o `OPTIONS` verso un'URL inesistente risponde 404 invece di 500.
- L'aggiunta di una copia con una collocazione o uno stato inesistente risponde con il messaggio
  giusto invece di «Codice di inventario già usato».

### Sicurezza
- Ruolo e stato dell'utente si rileggono dal database a ogni richiesta: un cambio di ruolo vale
  subito, e un utente disattivato perde l'accesso senza aspettare il logout.

### Modificato
- Integrazione continua: la cache di Composer usa la cartella indicata da `composer config cache-files-dir`.

## [1.0.0] - 2026-12-04

Prima versione completa, pronta per il deploy.

### Aggiunto
- Log con Monolog (accessi, operazioni sui prestiti, errori); in produzione gli errori non
  mostrano dettagli all'utente.
- Deploy con Docker: PHP-FPM, nginx e MySQL con `compose.yaml`; HTTPS automatico con Caddy
  (`compose.prod.yaml`); migrazioni applicate all'avvio.
- Script di backup del database con conservazione di 14 giorni.
- Integrazione continua su GitHub Actions: sintassi, PHPStan livello 6, PHPUnit con MySQL.
- Test unitari e di integrazione (41 test), anche sulla concorrenza dei prestiti.

### Modificato
- Le variabili d'ambiente del processo hanno la precedenza sul file `.env`.
- Repository e servizi ricevono la connessione dal costruttore (dependency injection) invece di
  usare un singleton.

## [0.5.0] - 2026-11-30

### Aggiunto
- Prestiti: registrazione, restituzione, prestiti scaduti, regole sul massimo di prestiti.
- Richieste di prestito dei lettori, accettate o rifiutate dall'amministratore.
- Pagina «I miei prestiti».
- Dashboard di amministrazione per autori, editori, categorie, lingue, biblioteche e collocazioni.
- Gestione degli utenti con link per impostare la password.
- Catalogo con ricerca, scheda del libro, inserimento in quattro passi, aggiunta di copie.
- Autenticazione con ruoli, protezione CSRF, recupero della password.

## [0.1.0] - 2026-11-08

### Aggiunto
- Scheletro dell'applicazione: front controller, router, configurazione da ambiente, layout.
