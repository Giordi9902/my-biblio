# Il database

Schema logico ricavato dal [modello di dominio](modello.md). DDL in
[`database/migrations/`](../database/migrations/): i file numerati si eseguono in ordine, una
volta sola (dalla fase 08 lo fa `bin/migrate.php`).

## Schema ER

```mermaid
erDiagram
    ruoli ||--o{ utenti : ""
    utenti ||--o{ prestiti : "lettore"
    libri ||--o{ copie : ""
    libri ||--o{ contributi : ""
    autori ||--o{ contributi : ""
    ruoli_contributo ||--o{ contributi : ""
    editori |o--o{ libri : ""
    categorie |o--o{ libri : ""
    lingue |o--o{ libri : ""
    biblioteche ||--o{ collocazioni : ""
    collocazioni ||--o{ copie : ""
    stati_conservazione ||--o{ copie : ""
    copie ||--o{ prestiti : ""

    libri {
        int id PK
        char isbn UK "ISBN-13, NULL ammesso"
        varchar titolo
        int editore_id FK
        int categoria_id FK
        int lingua_id FK
    }
    copie {
        int id PK
        int libro_id FK
        varchar codice_inventario UK
        int collocazione_id FK
        enum disponibilita
    }
    prestiti {
        int id PK
        int copia_id FK
        int utente_id FK
        date scadenza
        date restituito_il "NULL = in corso"
        int copia_in_corso UK "generata"
    }
    contributi {
        int libro_id PK
        int autore_id PK
        int ruolo_id PK
    }
```

## Decisioni

| Tema | Scelta | Motivo | Prezzo |
|---|---|---|---|
| Cancellazioni | `RESTRICT` sulle anagrafiche e sui prestiti, `CASCADE` da libro a copie e contributi | RD-08: un editore usato da cento libri non sparisce in silenzio; copie e contributi non esistono senza il libro | l'applicazione deve tradurre l'errore 1451 in un messaggio comprensibile |
| Disponibilità della copia | `ENUM` | insieme chiuso, usato dal codice, cambia solo con una nuova versione | aggiungere un valore richiede un `ALTER TABLE` (una migrazione) |
| Stato di conservazione | tabella di lookup | l'amministratore può volerlo personalizzare | una join in più |
| Ruoli utente | tabella `ruoli` con chiave esterna | il valore è validato dal DBMS, nessun refuso possibile | i nomi `admin`/`base` sono anche nel codice: vanno tenuti allineati |
| RD-02 | colonna generata `copia_in_corso` con indice `UNIQUE` | il vincolo è garantito dal database anche con due richieste simultanee | un trucco da spiegare: non tutti i DBMS hanno indici parziali |
| RD-07 | nessun `biblioteca_id` su `copie` | la biblioteca si ricava dalla collocazione: un dato in meno che può contraddirsi | una join per sapere in quale biblioteca è una copia |
| Codifica | `utf8mb4` + `utf8mb4_unicode_ci` | accenti, caratteri di altre lingue, ricerche senza distinguere maiuscole | indici su `VARCHAR` limitati a 190 caratteri per `email` |
| Password | `password_hash` `NULL` finché l'utente non la imposta | gli utenti creati dall'amministratore impostano la password con un link | il login deve rifiutare gli account senza password |
| Migrazioni | file numerati `NNN_descrizione.sql` | lo stato dello schema è versionato con il codice | in MySQL le istruzioni DDL non sono transazionali: una migrazione fallita a metà va sistemata a mano |

## Indici

Oltre a chiavi primarie, `UNIQUE` e chiavi esterne:

- `libri (titolo)` e `autori (cognome, nome)`: ricerca nel catalogo (RNF-08);
- `copie (libro_id, disponibilita)`: copie disponibili di un libro;
- `prestiti (utente_id, restituito_il)`: prestiti in corso di un lettore (RD-04);
- `prestiti (restituito_il, scadenza)`: prestiti scaduti (UC-14).
