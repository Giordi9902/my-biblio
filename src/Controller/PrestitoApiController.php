<?php

declare(strict_types=1);

namespace MyBiblio\Controller;

use DateTimeImmutable;
use MyBiblio\Core\Log;
use MyBiblio\Domain\PrestitoNonPossibile;
use MyBiblio\Http\Sessione;

/**
 * API dei prestiti per l'amministratore (UC-11, UC-12, UC-13, UC-14).
 */
final class PrestitoApiController extends Controller
{
    public function inCorso(): void
    {
        $this->json(['dati' => $this->app->prestiti()->inCorso(isset($_GET['scaduti']))]);
    }

    public function richieste(): void
    {
        $this->json(['dati' => $this->app->richieste()->inAttesa()]);
    }

    /** Lettori attivi, per la scelta nel form del prestito. */
    public function lettori(): void
    {
        $this->json(['dati' => array_values(array_filter($this->app->utenti()->elenco(), fn ($u) => (bool) $u['attivo']))]);
    }

    /** Copie disponibili: di un libro (?libro=) o per codice di inventario (?inventario=). */
    public function copie(): void
    {
        $libro = isset($_GET['libro']) ? (int) $_GET['libro'] : null;
        $this->json(['dati' => $this->app->copie()->disponibili($libro, trim((string) ($_GET['q'] ?? '')))]);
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
        $this->esegui(fn () => ['id' => $this->app->servizioPrestiti()->presta(
            (int) ($d['copia_id'] ?? 0), (int) ($d['utente_id'] ?? 0), (int) Sessione::idUtente(), $scadenza)], 201);
    }

    public function restituisci(string $id): void
    {
        $stato = $this->corpo()['stato_conservazione_id'] ?? null;
        $this->esegui(function () use ($id, $stato) {
            $this->app->servizioPrestiti()->restituisci((int) $id, $stato ? (int) $stato : null);
            return [];
        });
    }

    public function accetta(string $id): void
    {
        $copia = (int) ($this->corpo()['copia_id'] ?? 0);
        $this->esegui(fn () => ['prestito_id' => $this->app->servizioPrestiti()->accetta((int) $id, $copia, (int) Sessione::idUtente())]);
    }

    public function rifiuta(string $id): void
    {
        $motivo = mb_substr(trim((string) ($this->corpo()['motivo'] ?? '')), 0, 255);
        $this->esegui(function () use ($id, $motivo) {
            $this->app->servizioPrestiti()->rifiuta((int) $id, $motivo);
            return [];
        });
    }

    /** Esegue un'operazione del servizio e traduce le regole violate in 409. */
    private function esegui(callable $operazione, int $stato = 200): void
    {
        try {
            $risultato = $operazione();
            Log::logger()->info('Operazione sui prestiti', ['url' => $_SERVER['REQUEST_URI'] ?? '', 'admin' => Sessione::idUtente()] + $risultato);
            $this->json(['ok' => true] + $risultato, $stato);
        } catch (PrestitoNonPossibile $e) {
            $this->json(['errore' => $e->getMessage()], 409);
        }
    }
}
