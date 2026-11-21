<?php

declare(strict_types=1);

namespace MyBiblio\Controller;

use MyBiblio\Core\ErroreDb;
use MyBiblio\Repository\AnagraficaRepository;
use PDOException;

/**
 * Creazione rapida di un editore dal form del libro (UC-07, flusso 2b).
 */
final class EditoreApiController extends Controller
{
    public function crea(): void
    {
        $nome = trim((string) ($this->corpo()['nome'] ?? ''));
        if ($nome === '') {
            $this->json(['errore' => 'Il nome è obbligatorio.'], 422);
            return;
        }
        try {
            $id = AnagraficaRepository::salva('editori', ['nome' => $nome]);
            $this->json(['ok' => true, 'id' => $id, 'etichetta' => $nome], 201);
        } catch (PDOException $e) {
            [$stato, $messaggio] = ErroreDb::traduci($e);
            $this->json(['errore' => $messaggio], $stato);
        }
    }
}
