# Casi d'uso di My Biblio

Casi d'uso della prima release (`v1.0.0`), ricavati dai requisiti di [`requisiti.md`](requisiti.md).
Ogni caso d'uso cita i requisiti funzionali (RF) e le regole di dominio (RD) che realizza.

## 1. Attori

| Attore | Ruolo nel sistema | Note |
|---|---|---|
| Visitatore | nessun account | |
| Lettore | ruolo `base` | specializza il Visitatore: può fare tutto ciò che fa il visitatore |
| Amministratore | ruolo `admin` | precondizione di tutti i suoi casi d'uso: ha fatto l'accesso |

## 2. Elenco dei casi d'uso

| ID | Caso d'uso | Attore | Requisiti | Relazioni |
|---|---|---|---|---|
| UC-01 | Cercare nel catalogo | Visitatore | RF-01 | |
| UC-02 | Consultare la scheda di un libro | Visitatore | RF-02 | esteso da UC-06 |
| UC-03 | Registrarsi | Visitatore | RF-03 | |
| UC-04 | Accedere (e uscire) | Lettore, Amministratore | RF-04 | precondizione, non `«include»` |
| UC-05 | Consultare i propri prestiti | Lettore | RF-05 | |
| UC-06 | Richiedere un prestito | Lettore | RF-06 | `«extend»` UC-02 |
| UC-07 | Catalogare un libro | Amministratore | RF-07, RF-08 | |
| UC-08 | Aggiungere una copia | Amministratore | RF-09 | |
| UC-09 | Gestire le anagrafiche | Amministratore | RF-10, RF-11 | |
| UC-10 | Gestire gli utenti | Amministratore | RF-12 | |
| UC-11 | Gestire le richieste di prestito | Amministratore | RF-14 | `«include»` UC-12 |
| UC-12 | Registrare un prestito | Amministratore | RF-13 | |
| UC-13 | Registrare una restituzione | Amministratore | RF-13 | |
| UC-14 | Consultare i prestiti scaduti | Amministratore | RF-15 | |

I requisiti Could (RF-16 riepilogo, RF-17 promemoria, RF-18 collane) non hanno ancora un caso
d'uso: si scrive quando entrano nel lavoro.

![Casi d'uso di visitatore e lettore](img/casi-uso-lettore.webp)

![Casi d'uso dell'amministratore](img/casi-uso-amministratore.webp)

### Scelte di modellazione

- **Accedere non è incluso negli altri casi d'uso.** È un caso d'uso a sé (ha un obiettivo:
  identificarsi), e per gli altri è una *precondizione*. Collegarlo con `«include»` a ogni caso
  d'uso del lettore e dell'amministratore riempirebbe il diagramma di frecce senza aggiungere
  informazione.
- **Un caso d'uso per anagrafica, non quattro.** "Gestire le anagrafiche" e "Gestire gli utenti"
  raccolgono inserimento, modifica, eliminazione e ricerca (CRUD): sono operazioni brevi e
  uguali fra loro. "Catalogare un libro" resta separato perché è il flusso più lungo.
- **UC-06 estende UC-02.** La richiesta parte dalla scheda del libro, ed è possibile solo nel
  punto di estensione *"il libro ha almeno una copia disponibile"*.
- **UC-11 include UC-12.** Accettare una richiesta significa consegnare una copia, cioè registrare
  un prestito: il passo è lo stesso di UC-12 e si scrive una volta sola. Il rifiuto è un flusso
  alternativo e non arriva all'inclusione.

## 3. Scenari

Formato: attore, precondizioni, flusso principale, flussi alternativi (numerati sul passo da cui
partono), postcondizioni.

### UC-01 Cercare nel catalogo

- **Attore**: Visitatore (quindi anche Lettore e Amministratore)
- **Precondizioni**: nessuna
- **Flusso principale**
  1. Il visitatore apre il catalogo.
  2. Il sistema mostra i libri, ordinati per titolo, con autori e numero di copie disponibili.
  3. Il visitatore scrive un testo di ricerca (titolo, autore o ISBN) o sceglie una categoria.
  4. Il sistema mostra solo i libri che corrispondono.
  5. Il visitatore sceglie un libro: continua in UC-02.
- **Flussi alternativi**
  - 4a. Nessun libro corrisponde: il sistema lo dice e propone di cancellare i filtri.
  - 3a. Il testo è un ISBN con trattini o spazi: il sistema lo normalizza prima di cercare.
- **Postcondizioni**: nessuna modifica ai dati.

### UC-02 Consultare la scheda di un libro

- **Attore**: Visitatore
- **Precondizioni**: il libro esiste
- **Flusso principale**
  1. Il sistema mostra titolo, autori con il loro ruolo, editore, anno, lingua, categoria e ISBN.
  2. Il sistema elenca le copie con collocazione e disponibilità (disponibile / in prestito).
  - **Punto di estensione** *richiesta*: se il libro ha almeno una copia disponibile → UC-06.
- **Flussi alternativi**
  - 1a. Il libro non esiste (link vecchio): pagina "non trovato" con il link al catalogo.
- **Postcondizioni**: nessuna modifica ai dati. Il nome di chi ha una copia in prestito non è
  mostrato (RNF-03).

### UC-06 Richiedere un prestito

- **Attore**: Lettore
- **Precondizioni**: il lettore ha fatto l'accesso; è nella scheda di un libro con almeno una copia
  disponibile
- **Flusso principale**
  1. Il lettore sceglie "Richiedi in prestito".
  2. Il sistema verifica che il lettore possa ricevere un prestito (RD-04).
  3. Il sistema registra la richiesta, in stato *in attesa*, e lo conferma al lettore.
  4. La richiesta compare in UC-05 ("I miei prestiti") e in UC-11 per l'amministratore.
- **Flussi alternativi**
  - 1a. Il lettore non ha fatto l'accesso: il sistema lo porta al login e poi torna alla scheda.
  - 2a. Il lettore ha prestiti scaduti o ha raggiunto il massimo: il sistema spiega perché la
    richiesta non è possibile e non registra niente.
  - 2b. Il lettore ha già una richiesta in attesa per lo stesso libro: il sistema lo dice.
  - 3a. Nel frattempo l'ultima copia è stata prestata: il sistema non registra la richiesta e
    aggiorna la disponibilità.
- **Postcondizioni**: esiste una richiesta *in attesa* per il libro (non per una copia: la copia
  la sceglie l'amministratore in UC-11).

### UC-07 Catalogare un libro

- **Attore**: Amministratore
- **Precondizioni**: l'amministratore ha fatto l'accesso
- **Flusso principale**
  1. L'amministratore sceglie "Nuovo libro".
  2. Inserisce i dati del libro: titolo, ISBN, anno, editore, categoria, lingua.
  3. Aggiunge uno o più autori, ognuno con il suo ruolo (autore, curatore, traduttore…).
  4. Inserisce la prima copia: codice di inventario, biblioteca, collocazione, stato.
  5. Il sistema mostra un riepilogo; l'amministratore conferma.
  6. Il sistema salva libro, contributi e copia **in un'unica operazione** (RNF-04) e mostra la
     scheda del nuovo libro.
- **Flussi alternativi**
  - 2a. L'ISBN esiste già (RD-05): il sistema mostra il libro esistente e propone UC-08
    (aggiungere una copia) invece di creare un doppione.
  - 2b. L'editore non c'è: l'amministratore lo crea senza lasciare la procedura.
  - 3a. L'autore non c'è: come 2b.
  - 3b. Lo stesso autore con lo stesso ruolo due volte (RD-06): il sistema lo segnala.
  - 4a. Il codice di inventario esiste già (RD-05): il sistema lo segnala.
  - 6a. Il salvataggio fallisce: non resta salvato niente e i dati inseriti non si perdono.
  - Modifica (RF-08): stessi passi 2–3 su un libro esistente. Eliminazione: possibile solo se
    nessuna copia è in prestito; elimina anche le copie.
- **Postcondizioni**: il libro, i suoi contributi e una copia disponibile sono nel catalogo.

### UC-12 Registrare un prestito

- **Attore**: Amministratore
- **Precondizioni**: l'amministratore ha fatto l'accesso
- **Flusso principale**
  1. L'amministratore cerca la copia (per codice di inventario o dal libro).
  2. Sceglie il lettore.
  3. Il sistema verifica che la copia sia disponibile (RD-02) e che il lettore possa ricevere un
     prestito (RD-04), e propone la scadenza predefinita.
  4. L'amministratore conferma, eventualmente cambiando la scadenza.
  5. Il sistema registra il prestito e la copia diventa *in prestito*.
- **Flussi alternativi**
  - 3a. La copia è già in prestito: il sistema mostra a chi e con quale scadenza; nessun prestito.
  - 3b. Il lettore ha prestiti scaduti o ha raggiunto il massimo: il sistema lo segnala; nessun
    prestito.
  - 5a. Due amministratori prestano la stessa copia nello stesso momento: uno solo dei due
    prestiti viene registrato, l'altro riceve l'errore di 3a.
- **Postcondizioni**: un prestito *in corso* collega la copia al lettore; la copia non è più
  disponibile.

### UC-11 Gestire le richieste di prestito

- **Attore**: Amministratore
- **Precondizioni**: l'amministratore ha fatto l'accesso
- **Flusso principale**
  1. Il sistema elenca le richieste *in attesa*, dalla più vecchia.
  2. L'amministratore sceglie una richiesta e una copia disponibile del libro.
  3. **Include UC-12** dal passo 3, con copia e lettore già scelti.
  4. La richiesta diventa *accettata* ed è collegata al prestito.
- **Flussi alternativi**
  - 2a. L'amministratore rifiuta la richiesta, con un motivo facoltativo: la richiesta diventa
    *rifiutata* e il lettore lo vede in UC-05.
  - 2b. Non ci sono più copie disponibili: la richiesta resta in attesa.
- **Postcondizioni**: la richiesta non è più *in attesa*.

### UC-13 Registrare una restituzione

- **Attore**: Amministratore
- **Precondizioni**: la copia ha un prestito in corso
- **Flusso principale**
  1. L'amministratore cerca la copia o il prestito.
  2. Conferma la restituzione; può aggiornare lo stato di conservazione della copia.
  3. Il sistema registra la data di restituzione e la copia torna *disponibile*.
- **Postcondizioni**: il prestito è concluso e resta nello storico del lettore.

### Casi d'uso brevi

- **UC-03 Registrarsi**: nome, cognome, email, password; il sistema verifica che l'email non sia
  già usata e crea un lettore (ruolo `base`). Solo i dati di RNF-03.
- **UC-04 Accedere**: email e password; dopo tre errori il sistema rallenta i tentativi. Uscire
  chiude la sessione.
- **UC-05 Consultare i propri prestiti**: prestiti in corso (con scadenza, evidenziati se scaduti),
  richieste in attesa o rifiutate, prestiti restituiti.
- **UC-08 Aggiungere una copia**: dalla scheda del libro, come il passo 4 di UC-07.
- **UC-09 Gestire le anagrafiche**: elenco, ricerca, inserimento, modifica ed eliminazione di
  autori, editori, categorie, lingue, biblioteche e collocazioni; l'eliminazione di un valore in
  uso è rifiutata (RD-08).
- **UC-10 Gestire gli utenti**: elenco, ricerca, creazione, modifica del ruolo, disattivazione.
  Un amministratore non può togliersi da solo il ruolo `admin`.
- **UC-14 Consultare i prestiti scaduti**: prestiti in corso con scadenza passata (RD-03), dal più
  vecchio, con lettore ed email per il sollecito.

## 4. Tracciabilità requisiti ↔ casi d'uso

| Requisito | Casi d'uso |
|---|---|
| RF-01 | UC-01 |
| RF-02 | UC-02 |
| RF-03 | UC-03 |
| RF-04 | UC-04 |
| RF-05 | UC-05 |
| RF-06 | UC-06 |
| RF-07, RF-08 | UC-07 |
| RF-09 | UC-08 (e UC-07, flusso 2a) |
| RF-10, RF-11 | UC-09 |
| RF-12 | UC-10 |
| RF-13 | UC-12, UC-13 |
| RF-14 | UC-11 |
| RF-15 | UC-14 |
| RF-16, RF-17, RF-18 | — (Could, da modellare) |

## 5. Questioni aperte

- Valori di RD-04 (massimo di prestiti e durata): da decidere nell'implementazione dei prestiti.
- Una richiesta in attesa scade dopo un certo tempo? Per ora no.
