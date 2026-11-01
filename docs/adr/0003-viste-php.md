# ADR 0003 · Viste in PHP puro, interfaccia con Bootstrap

- **Stato**: accettata
- **Data**: 2026-11-01

## Decisione
Le viste sono file PHP in `views/`, con un layout comune e una funzione `e()` per l'escape.
Bootstrap 5 e DataTables sono serviti come file locali in `public/assets/vendor`, senza CDN e
senza una build JavaScript.

## Alternative
- **Twig**: escape automatico e sintassi più pulita; scartato per non aggiungere un linguaggio.
  Il prezzo è la disciplina: ogni valore stampato passa da `e()`.
- **Single page application** (React, Vue): richiede una build e un'API per tutto; scartata
  per RNF-06 e perché le pagine pubbliche devono funzionare anche senza JavaScript.

## Conseguenze
- Nessun passo di build: si copia la cartella e funziona.
- RNF-05 e RNF-07 (smartphone, accessibilità) si appoggiano ai componenti di Bootstrap.
