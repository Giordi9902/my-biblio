<?php

declare(strict_types=1);

namespace MyBiblio\Controller;

use DateTimeImmutable;
use MyBiblio\Core\Database;
use MyBiblio\Domain\PrestitoNonPossibile;
use MyBiblio\Http\Sessione;
use MyBiblio\Repository\PrestitoRepository;
use MyBiblio\Repository\RichiestaRepository;
use MyBiblio\Repository\UtenteRepository;

/**
 * API dei prestiti per l'amministratore (UC-11, UC-12, UC-13, UC-14).
 */
final class PrestitoApiController extends Controller
{
    public function inCorso(): void
    {
        $this->json(['dati' => PrestitoRepository::inCorso(isset($_GET['scaduti']))]);
    }

    public function richieste(): void
    {
        $this->json(['dati' => RichiestaRepository::inAttesa()]);
    }

    /** Lettori attivi, per la scelta nel form del prestito. */
    public function lettori(): void
    {
        $this->json(['dati' => array_values(array_filter(UtenteRepository::elenco(), fn ($u) => (bool) $u['attivo']))]);
    }

    /** Copie disponibili: di un libro (?libro=) o per codice di inventario (?inventario=). */
    public function copie(): void
    {
        $sql = "SELECT k.id, k.codice_inventario, l.titolo, col.nome AS collocazione
                FROM copie k JOIN libri l ON l.id = k.libro_id JOIN collocazioni col ON col.id = k.collocazione_id
                WHERE k.disponibilita = 'disponibile'";
        $param = [];
        if (isset($_GET['libro'])) {
            $sql .= ' AND k.libro_id = ?';
            $param[] = (int) $_GET['libro'];
        } else {
            $sql .= ' AND (k.codice_inventario LIKE ? OR l.titolo LIKE ?)';
            $param[] = $param[] = '%' . trim((string) ($_GET['q'] ?? '')) . '%';
        }
        $st = Database::connessione()->prepare($sql . ' ORDER BY l.titolo, k.codice_inventario LIMIT 50');
        $st->execute($param);
        $this->json(['dati' => $st->fetchAll()]);
    }

    public function presta(): void
    {
        $d = $this->corpo();
        $scadenza = null;
        if (!empty($d['scadenza'])) {
            $scadenza = DateTimeImmutable::createFromFormat('!Y-m-d', (string) $d['scadenza']) ?: null;
            if ($scadenza === null) {
                $this->json(['errore' => 'Data di scadenza non valida.'], 422);
                return;
            }
        }
        $this->esegui(fn () => ['id' => PrestitoController::servizio()->presta(
            (int) ($d['copia_id'] ?? 0), (int) ($d['utente_id'] ?? 0), (int) Sessione::idUtente(), $scadenza)], 201);
    }

    public function restituisci(string $id): void
    {
        $stato = $this->corpo()['stato_conservazione_id'] ?? null;
        $this->esegui(function () use ($id, $stato) {
            PrestitoController::servizio()->restituisci((int) $id, $stato ? (int) $stato : null);
            return [];
        });
    }

    public function accetta(string $id): void
    {
        $copia = (int) ($this->corpo()['copia_id'] ?? 0);
        $this->esegui(fn () => ['prestito_id' => PrestitoController::servizio()->accetta((int) $id, $copia, (int) Sessione::idUtente())]);
    }

    public function rifiuta(string $id): void
    {
        $motivo = mb_substr(trim((string) ($this->corpo()['motivo'] ?? '')), 0, 255);
        $this->esegui(function () use ($id, $motivo) {
            PrestitoController::servizio()->rifiuta((int) $id, $motivo);
            return [];
        });
    }

    /** Esegue un'operazione del servizio e traduce le regole violate in 409. */
    private function esegui(callable $operazione, int $stato = 200): void
    {
        try {
            $this->json(['ok' => true] + $operazione(), $stato);
        } catch (PrestitoNonPossibile $e) {
            $this->json(['errore' => $e->getMessage()], 409);
        }
    }
}
