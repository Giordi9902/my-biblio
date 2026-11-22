<?php

declare(strict_types=1);

namespace MyBiblio\Controller;

use MyBiblio\Repository\AnagraficaRepository;

/**
 * Creazione rapida di un autore dal form del libro (UC-07, flusso 3a).
 */
final class AutoreApiController extends Controller
{
    public function crea(): void
    {
        $d = $this->corpo();
        $nome = trim((string) ($d['nome'] ?? ''));
        $cognome = trim((string) ($d['cognome'] ?? ''));
        if ($nome === '' || $cognome === '') {
            $this->json(['errore' => 'Nome e cognome sono obbligatori.'], 422);
            return;
        }
        $id = AnagraficaRepository::salva('autori', ['nome' => $nome, 'cognome' => $cognome]);
        $this->json(['ok' => true, 'id' => $id, 'etichetta' => "$cognome, $nome"], 201);
    }
}
