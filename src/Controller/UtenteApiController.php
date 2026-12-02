<?php

declare(strict_types=1);

namespace MyBiblio\Controller;

use MyBiblio\Core\ErroreDb;
use MyBiblio\Http\Sessione;
use PDOException;

/**
 * UC-10 Gestire gli utenti. Gli utenti creati dall'amministratore ricevono un link per scegliere
 * la password: nessuna password provvisoria viaggia per email.
 */
final class UtenteApiController extends Controller
{
    public function elenco(): void
    {
        $this->json(['dati' => $this->app->utenti()->elenco()]);
    }

    public function crea(): void
    {
        $d = $this->corpo();
        $dati = ['nome' => trim((string) ($d['nome'] ?? '')), 'cognome' => trim((string) ($d['cognome'] ?? '')),
            'email' => trim((string) ($d['email'] ?? ''))];
        $ruolo = ($d['ruolo'] ?? 'base') === 'admin' ? 'admin' : 'base';
        $errori = AuthController::validaAnagrafica($dati);
        if ($errori !== []) {
            $this->json(['errore' => implode(' ', $errori), 'campi' => $errori], 422);
            return;
        }
        try {
            $id = $this->app->utenti()->crea($dati, null, $ruolo);
        } catch (PDOException $e) {
            [$stato] = ErroreDb::traduci($e);
            $this->json(['errore' => 'Esiste già un utente con questa email.'], $stato);
            return;
        }
        AuthController::inviaLink($this->app, $id, $dati['email'], 'Il tuo account in biblioteca');
        $this->json(['ok' => true, 'id' => $id], 201);
    }

    public function aggiorna(string $id): void
    {
        $utente = $this->app->utenti()->trova((int) $id);
        if ($utente === null) {
            $this->json(['errore' => 'Utente non trovato.'], 404);
            return;
        }
        $d = $this->corpo();
        $ruolo = ($d['ruolo'] ?? $utente['ruolo']) === 'admin' ? 'admin' : 'base';
        $attivo = filter_var($d['attivo'] ?? $utente['attivo'], FILTER_VALIDATE_BOOL);
        // Un amministratore non può togliersi da solo il ruolo o disattivarsi: resterebbe chiuso fuori.
        if ((int) $id === Sessione::idUtente() && ($ruolo !== 'admin' || !$attivo)) {
            $this->json(['errore' => 'Non puoi togliere a te stesso il ruolo di amministratore o disattivarti.'], 409);
            return;
        }
        $this->app->utenti()->aggiorna((int) $id, $ruolo, $attivo);
        $this->json(['ok' => true]);
    }

    public function reinviaLink(string $id): void
    {
        $utente = $this->app->utenti()->trova((int) $id);
        if ($utente === null) {
            $this->json(['errore' => 'Utente non trovato.'], 404);
            return;
        }
        AuthController::inviaLink($this->app, (int) $id, $utente['email'], 'Imposta la password');
        $this->json(['ok' => true]);
    }
}
