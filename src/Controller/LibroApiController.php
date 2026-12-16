<?php

declare(strict_types=1);

namespace MyBiblio\Controller;

use MyBiblio\Core\ErroreDb;
use MyBiblio\Domain\ValidatoreLibro;
use PDOException;

/**
 * API JSON dei libri. Lettura pubblica; scrittura solo per l'amministratore (regole in index.php).
 */
final class LibroApiController extends Controller
{
    public function elenco(): void
    {
        $this->json(['dati' => $this->app->libri()->cerca(trim((string) ($_GET['q'] ?? '')))]);
    }

    public function dettaglio(string $id): void
    {
        $libro = $this->app->libri()->trova((int) $id);
        $libro === null ? $this->json(['errore' => 'Libro non trovato.'], 404) : $this->json(['dati' => $libro]);
    }

    public function crea(): void
    {
        $this->salva(null);
    }

    public function aggiorna(string $id): void
    {
        if ($this->app->libri()->trova((int) $id) === null) {
            $this->json(['errore' => 'Libro non trovato.'], 404);
            return;
        }
        $this->salva((int) $id);
    }

    public function elimina(string $id): void
    {
        if ($this->app->libri()->trova((int) $id) === null) {
            $this->json(['errore' => 'Libro non trovato.'], 404);
            return;
        }
        if (!$this->app->libri()->elimina((int) $id)) {
            $this->json(['errore' => 'Il libro ha uno storico di prestiti e non si può eliminare.'], 409);
            return;
        }
        $this->json(['ok' => true]);
    }

    /** UC-08 Aggiungere una copia. */
    public function aggiungiCopia(string $id): void
    {
        if ($this->app->libri()->trova((int) $id) === null) {
            $this->json(['errore' => 'Libro non trovato.'], 404);
            return;
        }
        $v = new ValidatoreLibro();
        $copia = $v->validaCopia($this->corpo());
        if ($v->errori() !== []) {
            $this->json(['errore' => 'Controlla i campi evidenziati.', 'campi' => $v->errori()], 422);
            return;
        }
        try {
            $this->json(['ok' => true, 'id' => $this->app->copie()->aggiungi((int) $id, $copia)], 201);
        } catch (PDOException $e) {
            [$stato, $messaggio] = ErroreDb::traduci($e);
            if (ErroreDb::codice($e) === ErroreDb::DUPLICATO) {
                $this->json(['errore' => 'Codice di inventario già usato.', 'campi' => ['copia.codice_inventario' => 'Già usato.']], $stato);
                return;
            }
            $this->json(['errore' => $messaggio, 'campi' => []], $stato); // 1452: collocazione o stato inesistente
        }
    }

    private function salva(?int $id): void
    {
        $v = new ValidatoreLibro();
        $dati = $v->valida($this->corpo(), $id === null);
        if ($v->errori() !== []) {
            $this->json(['errore' => 'Controlla i campi evidenziati.', 'campi' => $v->errori()], 422);
            return;
        }
        // UC-07 flusso 2a: ISBN già in catalogo → si propone di aggiungere una copia.
        if ($dati['libro']['isbn'] !== null) {
            $esistente = $this->app->libri()->idPerIsbn($dati['libro']['isbn']);
            if ($esistente !== null && $esistente !== $id) {
                $this->json(['errore' => 'Questo ISBN è già in catalogo.', 'libro_id' => $esistente,
                    'campi' => ['isbn' => 'Già in catalogo.']], 409);
                return;
            }
        }
        try {
            $nuovoId = $this->app->libri()->salva($dati['libro'], $dati['contributi'], $dati['copia'], $id);
            $this->json(['ok' => true, 'id' => $nuovoId], $id === null ? 201 : 200);
        } catch (PDOException $e) {
            [$stato, $messaggio] = ErroreDb::traduci($e);
            $campi = ErroreDb::codice($e) === ErroreDb::DUPLICATO ? ['copia.codice_inventario' => 'Già usato.'] : [];
            $this->json(['errore' => $messaggio, 'campi' => $campi], $stato);
        }
    }
}
