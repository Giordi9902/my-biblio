# Modello di dominio e diagramma delle classi

Dal glossario di [`requisiti.md`](requisiti.md) e dagli scenari di [`casi-uso.md`](casi-uso.md).
Prima il **modello di dominio**, solo concetti del mondo reale, senza metodi né classi tecniche;
poi il **modello di progetto**, che aggiunge controller, repository e servizi.

## 1. Modello di dominio

```mermaid
classDiagram
    direction LR
    class Libro {
        isbn [0..1]
        titolo
        sottotitolo [0..1]
        anno [0..1]
        pagine [0..1]
    }
    class Copia {
        codiceInventario
        disponibilita
    }
    class Prestito {
        dataInizio
        scadenza
        restituitoIl [0..1]
    }
    class RichiestaPrestito {
        stato
        creataIl
        motivo [0..1]
    }
    class Utente {
        numeroTessera
        nome
        cognome
        email
        attivo
    }
    class Contributo {
        ordine
    }
    class Autore {
        nome
        cognome
    }
    class RuoloContributo {
        nome
    }
    class RuoloUtente {
        nome
    }
    class Editore {
        nome
    }
    class Categoria {
        nome
        codiceDewey [0..1]
    }
    class Lingua {
        nome
        codiceIso
    }
    class Biblioteca {
        nome
        indirizzo [0..1]
    }
    class Collocazione {
        nome
    }
    class StatoConservazione {
        nome
    }

    Libro "1" *-- "0..*" Copia : esemplari
    Libro "1" -- "1..*" Contributo
    Contributo "0..*" --> "1" Autore
    Contributo "0..*" --> "1" RuoloContributo
    Libro "0..*" --> "0..1" Editore
    Libro "0..*" --> "0..1" Categoria
    Libro "0..*" --> "0..1" Lingua
    Biblioteca "1" *-- "0..*" Collocazione
    Copia "0..*" --> "1" Collocazione : si trova in
    Copia "0..*" --> "1" StatoConservazione
    Prestito "0..*" --> "1" Copia
    Prestito "0..*" --> "1" Utente : lettore
    RichiestaPrestito "0..*" --> "1" Libro
    RichiestaPrestito "0..*" --> "1" Utente : lettore
    RichiestaPrestito "0..1" --> "0..1" Prestito : diventa
    Utente "0..*" --> "1" RuoloUtente
```

> Mermaid non ha la notazione della classe associativa: **Contributo** è disegnata come una classe
> fra Libro e Autore, ma concettualmente è la classe associativa della relazione molti-a-molti
> Libro–Autore (un libro ha uno o più autori, un autore scrive zero o più libri).

### Vincoli (in linguaggio naturale; in OCL dove è utile)

- **RD-02** Una copia ha al massimo un prestito in corso:
  `context Copia inv: self.prestiti->select(p | p.restituitoIl.oclIsUndefined())->size() <= 1`
- **RD-05** `isbn` è unico fra i libri (se presente); `codiceInventario` è unico fra le copie.
- **RD-06** La terna (libro, autore, ruolo) di un contributo è unica.
- **RD-07** La biblioteca di una copia è quella della sua collocazione: non serve un attributo
  `biblioteca` su Copia, si ricava dalla collocazione.
- La disponibilità di una copia è un valore di un insieme chiuso:
  `disponibile`, `in_prestito`, `smarrita`, `ritirata`.

### Scelte

- **Libro e Copia sono due classi**, legate da una composizione: una copia non esiste senza il
  suo libro, e cancellare un libro (senza prestiti in corso) cancella le sue copie.
- **Contributo è una classe associativa**, perché il ruolo appartiene alla coppia libro–autore,
  non al libro né all'autore: Umberto Eco è autore di un libro e curatore di un altro.
- **Prestito punta a Copia**, non a Libro (RD-01). La richiesta, invece, punta a Libro: il lettore
  chiede un titolo, la copia la sceglie l'amministratore.
- **Lettore e Amministratore non sono sottoclassi di Utente.** Sono lo stesso concetto con un
  ruolo diverso, e un utente può cambiare ruolo: una generalizzazione lo renderebbe impossibile
  senza cambiare classe all'oggetto.

## 2. Modello di progetto

```mermaid
classDiagram
    direction TB
    class Router
    class AuthMiddleware {
        +role(ruoli) callable
    }
    class Controller {
        <<abstract>>
        #render(vista, dati)
        #json(dati, stato)
        #redirect(url)
    }
    class CatalogoController
    class LibroController
    class LibroApiController
    class AuthController
    class PrestitoController
    class AdminController
    class AnagraficaApiController
    class UtenteApiController

    Controller <|-- CatalogoController
    Controller <|-- LibroController
    Controller <|-- LibroApiController
    Controller <|-- AuthController
    Controller <|-- PrestitoController
    Controller <|-- AdminController
    Controller <|-- AnagraficaApiController
    Controller <|-- UtenteApiController

    class LibroRepository
    class CopiaRepository
    class UtenteRepository
    class PrestitoRepository
    class RichiestaRepository
    class AnagraficaRepository {
        +elenco(tipo)
        +salva(tipo, dati)
        +elimina(tipo, id)
    }
    class ServizioPrestiti {
        +presta(copiaId, utenteId, scadenza)
        +restituisci(prestitoId)
        +accetta(richiestaId, copiaId)
    }
    class RegolePrestito {
        +puoRicevere(attivi, scaduti) bool
        +scadenzaPredefinita(oggi) date
    }
    class Isbn {
        +normalizza(testo)$ string
        +valido(isbn)$ bool
    }

    Router ..> AuthMiddleware : before()
    Router ..> Controller : dispatch
    LibroApiController ..> LibroRepository
    LibroApiController ..> Isbn
    PrestitoController ..> ServizioPrestiti
    ServizioPrestiti ..> PrestitoRepository
    ServizioPrestiti ..> CopiaRepository
    ServizioPrestiti ..> RegolePrestito
    AnagraficaApiController ..> AnagraficaRepository
```

- I **controller** ricevono la richiesta HTTP e scelgono la risposta; non contengono SQL.
- I **repository** contengono l'SQL di un aggregato (libro con contributi e copie, prestiti…).
- **ServizioPrestiti** coordina le operazioni che toccano più tabelle in una transazione.
- **RegolePrestito** e **Isbn** sono logica pura, senza database: si testano da sole.
