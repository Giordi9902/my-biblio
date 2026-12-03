<?php

declare(strict_types=1);

namespace MyBiblio\Tests\Integrazione;

use MyBiblio\Core\Database;
use MyBiblio\Domain\RegolePrestito;
use MyBiblio\Domain\ServizioPrestiti;
use PDOException;

/**
 * UC-12 flusso 5a: due amministratori prestano la stessa copia nello stesso momento.
 */
final class ConcorrenzaTest extends DatabaseTestCase
{
    public function testFinchéUnaTransazioneTieneLaCopiaLAltraAspetta(): void
    {
        [, [$copia]] = $this->libroConCopie();
        $admin = $this->utente('Anna', 'admin');
        $lettore = $this->utente();

        // Prima connessione: la transazione blocca la riga della copia e non fa ancora commit.
        $prima = Database::daConfig();
        $prima->beginTransaction();
        $prima->query("SELECT disponibilita FROM copie WHERE id = $copia FOR UPDATE")->fetch();

        // Seconda connessione: il prestito deve aspettare il lock; dopo un secondo rinuncia.
        $seconda = Database::daConfig();
        $seconda->exec('SET SESSION innodb_lock_wait_timeout = 1');
        $servizio = new ServizioPrestiti($seconda, new RegolePrestito());
        try {
            $servizio->presta($copia, $lettore, $admin);
            self::fail('Il secondo prestito doveva restare in attesa del lock.');
        } catch (PDOException $e) {
            self::assertSame(1205, (int) $e->errorInfo[1]); // Lock wait timeout exceeded
        } finally {
            $prima->rollBack();
        }
        self::assertSame(0, (int) self::$pdo->query('SELECT COUNT(*) FROM prestiti')->fetchColumn());
    }

    public function testIlDatabaseRifiutaDuePrestitiInCorsoDellaStessaCopia(): void
    {
        [, [$copia]] = $this->libroConCopie();
        $admin = $this->utente('Anna', 'admin');
        $riga = ['copia_id' => $copia, 'utente_id' => $this->utente(), 'data_inizio' => date('Y-m-d'),
            'scadenza' => date('Y-m-d', strtotime('+30 days')), 'registrato_da' => $admin];
        $this->inserisci('prestiti', $riga);

        $this->expectException(PDOException::class);
        $this->expectExceptionMessage('uq_prestiti_copia_in_corso');
        $this->inserisci('prestiti', $riga);
    }

    public function testDopoLaRestituzioneLaCopiaSiPuoPrestareDiNuovo(): void
    {
        [, [$copia]] = $this->libroConCopie();
        $admin = $this->utente('Anna', 'admin');
        $riga = ['copia_id' => $copia, 'utente_id' => $this->utente(), 'data_inizio' => date('Y-m-d'),
            'scadenza' => date('Y-m-d', strtotime('+30 days')), 'registrato_da' => $admin];
        $primo = $this->inserisci('prestiti', $riga);
        self::$pdo->exec("UPDATE prestiti SET restituito_il = CURDATE() WHERE id = $primo");

        self::assertGreaterThan($primo, $this->inserisci('prestiti', $riga));
    }
}
