<?php

declare(strict_types=1);

namespace MyBiblio\Controller;

use MyBiblio\Core\ErroreDb;
use MyBiblio\Repository\AnagraficaRepository;
use PDOException;

/**
 * API della dashboard per lingue.
 */
final class LinguaApiController extends Controller
{
    public function elenco(): void
    {
        $this->json(['dati' => AnagraficaRepository::elenco('lingue')]);
    }

    public function crea(): void
    {
        $this->salva(null);
    }

    public function aggiorna(string $id): void
    {
        $this->salva((int) $id);
    }

    public function elimina(string $id): void
    {
        try {
            AnagraficaRepository::elimina('lingue', (int) $id);
            $this->json(['ok' => true]);
        } catch (PDOException $e) {
            [$stato, $messaggio] = ErroreDb::traduci($e);
            $this->json(['errore' => $messaggio], $stato);
        }
    }

    private function salva(?int $id): void
    {
        $dati = array_map(fn ($v) => is_string($v) ? trim($v) : $v, $this->corpo());
        foreach (['nome', 'codice_iso'] as $campo) {
            if (($dati[$campo] ?? '') === '') {
                $this->json(['errore' => 'Indica nome e codice ISO.'], 422);
                return;
            }
        }
        try {
            $nuovoId = AnagraficaRepository::salva('lingue', $dati, $id);
            $this->json(['ok' => true, 'id' => $nuovoId], $id === null ? 201 : 200);
        } catch (PDOException $e) {
            [$stato, $messaggio] = ErroreDb::traduci($e);
            $this->json(['errore' => $messaggio], $stato);
        }
    }
}
