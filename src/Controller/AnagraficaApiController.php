<?php

declare(strict_types=1);

namespace MyBiblio\Controller;

use MyBiblio\Core\ErroreDb;
use MyBiblio\Repository\AnagraficaRepository;
use PDOException;

/**
 * API della dashboard per tutte le anagrafiche (UC-09): le differenze fra un tipo e l'altro
 * sono dati (le regole qui sotto), non codice.
 */
final class AnagraficaApiController extends Controller
{
    /** tipo => campo => [obbligatorio, lunghezza massima] */
    private const REGOLE = [
        'autori'       => ['nome' => [true, 80], 'cognome' => [true, 80], 'note' => [false, 2000]],
        'editori'      => ['nome' => [true, 120]],
        'categorie'    => ['nome' => [true, 100], 'codice_dewey' => [false, 20]],
        'lingue'       => ['nome' => [true, 50], 'codice_iso' => [true, 2]],
        'biblioteche'  => ['nome' => [true, 100], 'indirizzo' => [false, 255]],
        'collocazioni' => ['biblioteca_id' => [true, 10], 'nome' => [true, 100]],
    ];

    public const TIPI = 'autori|editori|categorie|lingue|biblioteche|collocazioni';

    public function elenco(string $tipo): void
    {
        $this->json(['dati' => AnagraficaRepository::elenco($tipo)]);
    }

    public function crea(string $tipo): void
    {
        $this->salva($tipo, null);
    }

    public function aggiorna(string $tipo, string $id): void
    {
        $this->salva($tipo, (int) $id);
    }

    public function elimina(string $tipo, string $id): void
    {
        try {
            AnagraficaRepository::elimina($tipo, (int) $id);
            $this->json(['ok' => true]);
        } catch (PDOException $e) {
            [$stato, $messaggio] = ErroreDb::traduci($e);
            $this->json(['errore' => $messaggio], $stato);
        }
    }

    private function salva(string $tipo, ?int $id): void
    {
        $dati = [];
        $corpo = $this->corpo();
        foreach (self::REGOLE[$tipo] as $campo => [$obbligatorio, $max]) {
            $valore = trim((string) ($corpo[$campo] ?? ''));
            if ($obbligatorio && $valore === '') {
                $this->json(['errore' => "Il campo «{$campo}» è obbligatorio.", 'campo' => $campo], 422);
                return;
            }
            if (mb_strlen($valore) > $max) {
                $this->json(['errore' => "Il campo «{$campo}» ammette al massimo $max caratteri.", 'campo' => $campo], 422);
                return;
            }
            $dati[$campo] = $valore;
        }
        try {
            $nuovoId = AnagraficaRepository::salva($tipo, $dati, $id);
            $this->json(['ok' => true, 'id' => $nuovoId], $id === null ? 201 : 200);
        } catch (PDOException $e) {
            [$stato, $messaggio] = ErroreDb::traduci($e);
            $this->json(['errore' => $messaggio], $stato);
        }
    }
}
