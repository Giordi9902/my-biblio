# Requisiti di My Biblio

Documento dei requisiti della prima release (`v1.0.0`). Le priorità seguono il metodo **MoSCoW**:
**M** = Must (senza non si rilascia), **S** = Should (importante, ma si può rimandare),
**C** = Could (se avanza tempo), **W** = Won't (non in questa release).

## 1. Scopo e contesto

Un gestionale web per una biblioteca piccola: quella di casa, ma anche quella di una scuola o di
un'associazione. Serve a catalogare libri e copie, a sapere dove si trovano e a gestire i prestiti
ai lettori.

Fonti dei requisiti: il vecchio programma procedurale (branch `legacy`, vedi
`docs/legacy/inventario.md`), il suo schema del database e l'uso che ne fa chi cataloga i libri.

## 2. Stakeholder e attori

| Attore | Chi è | Cosa vuole |
|---|---|---|
| Visitatore | Chiunque apra il sito, senza account | Sapere se un libro c'è ed è disponibile |
| Lettore (ruolo `base`) | Chi prende libri in prestito | Vedere i propri prestiti e le scadenze, chiedere un libro |
| Amministratore (ruolo `admin`) | Chi cataloga e presta i libri | Catalogare in fretta, sapere dove sta ogni copia e chi ha cosa |

Il lettore può fare tutto ciò che fa il visitatore. Stakeholder senza accesso diretto: chi
ospiterà il sito (vincoli di hosting) e chi ne curerà il codice (manutenibilità).

## 3. Glossario

| Termine | Significato |
|---|---|
| **Libro** | L'opera come pubblicazione: titolo, autori, editore, anno, ISBN. Esiste una volta sola nel catalogo |
| **Copia** | Un esemplare fisico di un libro, con un codice di inventario, una collocazione e uno stato di conservazione. Un libro può avere zero, una o più copie |
| **Prestito** | La consegna di una **copia** (non di un libro) a un lettore, con data di inizio, scadenza e restituzione |
| **Richiesta di prestito** | La domanda di un lettore per un libro disponibile; diventa un prestito quando l'amministratore consegna una copia |
| **Disponibilità** | Stato di una copia: disponibile, in prestito, in consultazione, smarrita, ritirata |
| **Contributo** | Il legame tra un libro e un autore, con un **ruolo di contributo** (autore, curatore, traduttore) |
| **Ruolo utente** | Il livello di accesso di un account: `base` (lettore) o `admin`. Da non confondere con il ruolo di contributo |
| **Tessera** | Il codice univoco che identifica un lettore |
| **Biblioteca / collocazione** | Dove sta una copia: la sede e, dentro la sede, lo scaffale o la stanza |
| **Stato di conservazione** | Nuovo, buono, usurato, danneggiato |

## 4. Requisiti funzionali

| ID | Requisito | Attore | Priorità |
|---|---|---|---|
| RF-01 | Consultare il catalogo e cercare per titolo, autore, ISBN e categoria | Visitatore | M |
| RF-02 | Vedere la scheda di un libro: autori con ruolo, editore, dati di pubblicazione, copie e disponibilità | Visitatore | M |
| RF-03 | Registrarsi come lettore | Visitatore | S |
| RF-04 | Accedere con email e password, e uscire | Lettore, Amministratore | M |
| RF-05 | Vedere i propri prestiti, in corso e passati, con le scadenze | Lettore | M |
| RF-06 | Chiedere in prestito un libro che ha almeno una copia disponibile | Lettore | S |
| RF-07 | Inserire un libro con autori e ruoli, editore, categoria, lingua e la prima copia | Amministratore | M |
| RF-08 | Modificare ed eliminare un libro | Amministratore | M |
| RF-09 | Aggiungere copie a un libro già in catalogo | Amministratore | M |
| RF-10 | Gestire autori, editori, categorie e lingue | Amministratore | M |
| RF-11 | Gestire biblioteche e collocazioni | Amministratore | S |
| RF-12 | Gestire gli utenti e il loro ruolo | Amministratore | M |
| RF-13 | Registrare il prestito di una copia a un lettore e la sua restituzione | Amministratore | M |
| RF-14 | Accettare o rifiutare le richieste di prestito | Amministratore | S |
| RF-15 | Vedere i prestiti scaduti | Amministratore | S |
| RF-16 | Vedere un riepilogo con i numeri principali (libri, copie, prestiti attivi e scaduti) | Amministratore | C |
| RF-17 | Ricevere un promemoria via email prima della scadenza | Lettore | C |
| RF-18 | Gestire le collane e il numero di un libro nella collana | Amministratore | C |
| RF-19 | Catalogare riviste, fascicoli e articoli | Amministratore | W |
| RF-20 | Catalogare tutorial, software e allegati multimediali | Amministratore | W |
| RF-21 | Calcolare multe per i ritardi | Amministratore | W |
| RF-22 | Compilare la scheda di un libro a partire dall'ISBN con un servizio esterno | Amministratore | W |

## 5. Regole di dominio

| ID | Regola |
|---|---|
| RD-01 | Si presta una copia, non un libro |
| RD-02 | Una copia ha al massimo un prestito in corso |
| RD-03 | Un prestito in corso è scaduto se la data di oggi supera la scadenza |
| RD-04 | Un lettore ha un numero massimo di prestiti in corso e non riceve nuovi prestiti se ne ha di scaduti (valori decisi nell'implementazione dei prestiti) |
| RD-05 | Un ISBN identifica al massimo un libro; un codice di inventario identifica al massimo una copia |
| RD-06 | Ogni contributo ha un ruolo; lo stesso autore non compare due volte con lo stesso ruolo nello stesso libro |
| RD-07 | Una collocazione appartiene a una sola biblioteca; una copia sta in una collocazione della sua biblioteca |
| RD-08 | Un autore, un editore, una categoria o una lingua usati da almeno un libro non si possono eliminare |

## 6. Requisiti non funzionali

| ID | Requisito | Priorità |
|---|---|---|
| RNF-01 | Sicurezza: password salvate solo come hash, protezione CSRF sui form, query preparate, ruoli controllati sul server | M |
| RNF-02 | Nessun segreto nel codice: la configurazione sta in variabili d'ambiente (`.env` escluso dal repository) | M |
| RNF-03 | Privacy: dei lettori si salvano solo i dati necessari (nome, cognome, email, tessera) | M |
| RNF-04 | Integrità: le operazioni che toccano più tabelle sono atomiche (transazioni) | M |
| RNF-05 | Interfaccia in italiano, utilizzabile da smartphone | M |
| RNF-06 | Portabilità: PHP 8.1 o successivo e MySQL/MariaDB, senza servizi a pagamento | M |
| RNF-07 | Accessibilità: form con etichette, contrasto sufficiente, uso completo da tastiera | S |
| RNF-08 | Prestazioni: catalogo fluido fino a 20 000 libri, pagine servite in meno di un secondo | S |
| RNF-09 | Manutenibilità: test automatici per le regole di dominio e le validazioni | S |

## 7. Vincoli

- Sviluppato da una persona, nel tempo libero.
- Codice pubblico su GitHub: niente segreti né dati personali nel repository.
- Nomi di tabelle, colonne e URL in italiano; nomi delle classi in inglese.
