# Architettura

## Componenti

```mermaid
flowchart LR
    B[Browser] -->|HTTP| W[nginx / php -S]
    W --> FC[public/index.php<br/>front controller]
    FC --> R[Router<br/>bramus/router]
    R -->|before| MW[Middleware Auth + CSRF]
    R --> C[Controller]
    C --> V[Viste PHP<br/>views/]
    C --> S[Servizi e regole<br/>src/Domain]
    C --> RP[Repository<br/>src/Repository]
    S --> RP
    RP --> DB[(MySQL)]
    C -.->|JSON| B
```

Un'architettura **a livelli** (presentazione, applicazione, dati) con un **front controller**: ogni
richiesta passa da `public/index.php`, che carica la configurazione, applica le regole di accesso
e smista verso un controller. Le pagine sono renderizzate sul server; le parti interattive
(dashboard, ricerca) chiamano un'API JSON sotto `/api`.

## Percorso di una richiesta

```mermaid
sequenceDiagram
    actor L as Lettore
    participant FC as index.php
    participant R as Router
    participant A as Auth
    participant C as PrestitoController
    participant P as PrestitoRepository
    L->>FC: GET /prestiti
    FC->>R: run()
    R->>A: before('/prestiti')
    alt non autenticato
        A-->>L: 302 /login
    else autenticato
        R->>C: mieiPrestiti()
        C->>P: perUtente(id)
        P-->>C: righe
        C-->>L: 200 HTML (views/prestiti/miei.php)
    end
```

## Struttura delle cartelle

```
public/            document root: index.php, asset statici
src/
  Controller/      un controller per area (catalogo, libri, auth, prestiti, admin)
  Domain/          regole pure (Isbn, RegolePrestito) e servizi (ServizioPrestiti)
  Repository/      SQL con PDO, un repository per aggregato
  Http/            Middleware, Csrf, Sessione, Risposte
  Core/            Database, Config, View
views/             viste PHP con layout
database/          migrazioni SQL e dati di esempio
bin/               script da riga di comando (migrate, serve)
tests/             PHPUnit (dalla fase 13)
```

## Tecnologie

| Esigenza | Scelta | ADR |
|---|---|---|
| Framework | nessuno: PHP 8.1+ con poche librerie | [0001](adr/0001-niente-framework.md) |
| Routing | `bramus/router` | [0001](adr/0001-niente-framework.md) |
| Accesso ai dati | PDO con query preparate, senza ORM | [0002](adr/0002-pdo-senza-orm.md) |
| Viste | PHP puro con escape esplicito | [0003](adr/0003-viste-php.md) |
| Configurazione | variabili d'ambiente (`vlucas/phpdotenv` in sviluppo) | [0004](adr/0004-configurazione-da-ambiente.md) |
| Interfaccia | Bootstrap 5 e DataTables, file locali | [0003](adr/0003-viste-php.md) |
| Email | PHPMailer (link di impostazione password) | — |
| Log | Monolog (dalla fase 15) | — |
