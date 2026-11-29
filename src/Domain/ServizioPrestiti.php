<?php

declare(strict_types=1);

namespace MyBiblio\Domain;

use DateTimeImmutable;
use MyBiblio\Core\Database;
use PDO;
use Throwable;

/**
 * Le operazioni sui prestiti che toccano più tabelle, ognuna in una transazione.
 *
 * Concorrenza (UC-12, flusso 5a): la riga della copia e quella del lettore si leggono con
 * SELECT … FOR UPDATE. Chi arriva secondo aspetta il commit del primo e poi vede la copia già
 * in prestito. In più l'indice UNIQUE su prestiti.copia_in_corso fa da rete di sicurezza.
 */
final class ServizioPrestiti
{
    public function __construct(private readonly RegolePrestito $regole)
    {
    }

    /** UC-12 Registrare un prestito. Restituisce l'id del prestito. */
    public function presta(int $copiaId, int $utenteId, int $adminId, ?DateTimeImmutable $scadenza = null): int
    {
        return $this->inTransazione(fn (PDO $pdo) => $this->prestaInTransazione($pdo, $copiaId, $utenteId, $adminId, $scadenza));
    }

    /** UC-13 Registrare una restituzione. */
    public function restituisci(int $prestitoId, ?int $statoConservazioneId = null): void
    {
        $this->inTransazione(function (PDO $pdo) use ($prestitoId, $statoConservazioneId): void {
            $st = $pdo->prepare('SELECT copia_id, restituito_il FROM prestiti WHERE id = ? FOR UPDATE');
            $st->execute([$prestitoId]);
            $p = $st->fetch();
            if ($p === false) {
                throw new PrestitoNonPossibile('Prestito inesistente.');
            }
            if ($p['restituito_il'] !== null) {
                throw new PrestitoNonPossibile('Il prestito risulta già restituito.');
            }
            $pdo->prepare('UPDATE prestiti SET restituito_il = CURDATE() WHERE id = ?')->execute([$prestitoId]);
            $sql = "UPDATE copie SET disponibilita = 'disponibile'"
                . ($statoConservazioneId !== null ? ', stato_conservazione_id = :stato' : '') . ' WHERE id = :id';
            $param = ['id' => $p['copia_id']] + ($statoConservazioneId !== null ? ['stato' => $statoConservazioneId] : []);
            $pdo->prepare($sql)->execute($param);
        });
    }

    /** UC-06 Richiedere un prestito. Restituisce l'id della richiesta. */
    public function richiedi(int $libroId, int $utenteId): int
    {
        return $this->inTransazione(function (PDO $pdo) use ($libroId, $utenteId): int {
            $this->bloccaUtente($pdo, $utenteId);
            $st = $pdo->prepare("SELECT COUNT(*) FROM richieste_prestito WHERE libro_id = ? AND utente_id = ? AND stato = 'in_attesa'");
            $st->execute([$libroId, $utenteId]);
            if ((int) $st->fetchColumn() > 0) {
                throw new PrestitoNonPossibile('Hai già una richiesta in attesa per questo libro.');
            }
            $st = $pdo->prepare("SELECT COUNT(*) FROM copie WHERE libro_id = ? AND disponibilita = 'disponibile'");
            $st->execute([$libroId]);
            if ((int) $st->fetchColumn() === 0) {
                throw new PrestitoNonPossibile('Al momento non ci sono copie disponibili di questo libro.');
            }
            $pdo->prepare('INSERT INTO richieste_prestito (libro_id, utente_id) VALUES (?, ?)')->execute([$libroId, $utenteId]);
            return (int) $pdo->lastInsertId();
        });
    }

    /** UC-11 Accettare una richiesta: include UC-12 con la copia scelta. */
    public function accetta(int $richiestaId, int $copiaId, int $adminId): int
    {
        return $this->inTransazione(function (PDO $pdo) use ($richiestaId, $copiaId, $adminId): int {
            $r = $this->bloccaRichiesta($pdo, $richiestaId);
            $st = $pdo->prepare('SELECT libro_id FROM copie WHERE id = ?');
            $st->execute([$copiaId]);
            if ((int) $st->fetchColumn() !== (int) $r['libro_id']) {
                throw new PrestitoNonPossibile('La copia scelta non è del libro richiesto.');
            }
            $prestitoId = $this->prestaInTransazione($pdo, $copiaId, (int) $r['utente_id'], $adminId, null);
            $pdo->prepare("UPDATE richieste_prestito SET stato = 'accettata', prestito_id = ?, gestita_il = NOW() WHERE id = ?")
                ->execute([$prestitoId, $richiestaId]);
            return $prestitoId;
        });
    }

    /** UC-11 flusso 2a: rifiutare una richiesta. */
    public function rifiuta(int $richiestaId, ?string $motivo): void
    {
        $this->inTransazione(function (PDO $pdo) use ($richiestaId, $motivo): void {
            $this->bloccaRichiesta($pdo, $richiestaId);
            $pdo->prepare("UPDATE richieste_prestito SET stato = 'rifiutata', motivo = ?, gestita_il = NOW() WHERE id = ?")
                ->execute([$motivo === '' ? null : $motivo, $richiestaId]);
        });
    }

    private function prestaInTransazione(PDO $pdo, int $copiaId, int $utenteId, int $adminId, ?DateTimeImmutable $scadenza): int
    {
        $st = $pdo->prepare('SELECT disponibilita FROM copie WHERE id = ? FOR UPDATE');
        $st->execute([$copiaId]);
        $disponibilita = $st->fetchColumn();
        if ($disponibilita === false) {
            throw new PrestitoNonPossibile('Copia inesistente.');
        }
        if ($disponibilita !== 'disponibile') { // RD-02
            throw new PrestitoNonPossibile('La copia non è disponibile: risulta ' . str_replace('_', ' ', $disponibilita) . '.');
        }
        $this->bloccaUtente($pdo, $utenteId);

        $oggi = new DateTimeImmutable('today');
        $scadenza ??= $this->regole->scadenzaPredefinita($oggi);
        if ($scadenza < $oggi) {
            throw new PrestitoNonPossibile('La scadenza non può essere nel passato.');
        }
        $pdo->prepare('INSERT INTO prestiti (copia_id, utente_id, data_inizio, scadenza, registrato_da) VALUES (?, ?, ?, ?, ?)')
            ->execute([$copiaId, $utenteId, $oggi->format('Y-m-d'), $scadenza->format('Y-m-d'), $adminId]);
        $id = (int) $pdo->lastInsertId();
        $pdo->prepare("UPDATE copie SET disponibilita = 'in_prestito' WHERE id = ?")->execute([$copiaId]);
        return $id;
    }

    /** Blocca il lettore e verifica RD-04: due prestiti simultanei allo stesso lettore si mettono in fila. */
    private function bloccaUtente(PDO $pdo, int $utenteId): void
    {
        $st = $pdo->prepare('SELECT attivo FROM utenti WHERE id = ? FOR UPDATE');
        $st->execute([$utenteId]);
        $attivo = $st->fetchColumn();
        if ($attivo === false || !(bool) $attivo) {
            throw new PrestitoNonPossibile('Il lettore non esiste o è disattivato.');
        }
        $st = $pdo->prepare('SELECT COUNT(*) AS in_corso, COALESCE(SUM(scadenza < CURDATE()), 0) AS scaduti
                             FROM prestiti WHERE utente_id = ? AND restituito_il IS NULL');
        $st->execute([$utenteId]);
        $c = $st->fetch();
        $motivo = $this->regole->motivoRifiuto((int) $c['in_corso'], (int) $c['scaduti']);
        if ($motivo !== null) {
            throw new PrestitoNonPossibile($motivo);
        }
    }

    /** @return array<string, mixed> */
    private function bloccaRichiesta(PDO $pdo, int $richiestaId): array
    {
        $st = $pdo->prepare('SELECT libro_id, utente_id, stato FROM richieste_prestito WHERE id = ? FOR UPDATE');
        $st->execute([$richiestaId]);
        $r = $st->fetch();
        if ($r === false) {
            throw new PrestitoNonPossibile('Richiesta inesistente.');
        }
        if ($r['stato'] !== 'in_attesa') {
            throw new PrestitoNonPossibile('La richiesta è già stata gestita.');
        }
        return $r;
    }

    /**
     * @template T
     * @param callable(PDO): T $operazione
     * @return T
     */
    private function inTransazione(callable $operazione): mixed
    {
        $pdo = Database::connessione();
        $pdo->beginTransaction();
        try {
            $risultato = $operazione($pdo);
            $pdo->commit();
            return $risultato;
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }
}
