<?php

declare(strict_types=1);

namespace MyBiblio\Tests\Integrazione;

use DateTimeImmutable;
use MyBiblio\Domain\PrestitoNonPossibile;
use MyBiblio\Domain\RegolePrestito;
use MyBiblio\Domain\ServizioPrestiti;

/**
 * I flussi dei casi d'uso UC-06, UC-11, UC-12 e UC-13, sul database di prova.
 */
final class ServizioPrestitiTest extends DatabaseTestCase
{
    private ServizioPrestiti $servizio;
    private int $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->servizio = new ServizioPrestiti(self::$pdo, new RegolePrestito(durataGiorni: 30, massimoInCorso: 2));
        $this->admin = $this->utente('Anna', 'admin');
    }

    private function disponibilita(int $copia): string
    {
        return (string) self::$pdo->query("SELECT disponibilita FROM copie WHERE id = $copia")->fetchColumn();
    }

    public function testUc12UnPrestitoRendeLaCopiaNonDisponibile(): void
    {
        [, [$copia]] = $this->libroConCopie();
        $lettore = $this->utente();

        $id = $this->servizio->presta($copia, $lettore, $this->admin);

        self::assertSame('in_prestito', $this->disponibilita($copia));
        $scadenza = self::$pdo->query("SELECT scadenza FROM prestiti WHERE id = $id")->fetchColumn();
        self::assertSame((new DateTimeImmutable('today +30 days'))->format('Y-m-d'), $scadenza);
    }

    public function testUc12Flusso3aLaStessaCopiaNonSiPrestaDueVolte(): void
    {
        [, [$copia]] = $this->libroConCopie();
        $this->servizio->presta($copia, $this->utente(), $this->admin);

        $this->expectException(PrestitoNonPossibile::class);
        $this->expectExceptionMessage('non è disponibile');
        $this->servizio->presta($copia, $this->utente('Lucia'), $this->admin);
    }

    public function testUc12Flusso3bIlMassimoDiPrestitiBlocca(): void
    {
        [, $copie] = $this->libroConCopie(3);
        $lettore = $this->utente();
        $this->servizio->presta($copie[0], $lettore, $this->admin);
        $this->servizio->presta($copie[1], $lettore, $this->admin);

        $this->expectException(PrestitoNonPossibile::class);
        $this->expectExceptionMessage('massimo di 2');
        $this->servizio->presta($copie[2], $lettore, $this->admin);
    }

    public function testUc12Flusso3bUnPrestitoScadutoBlocca(): void
    {
        [, $copie] = $this->libroConCopie(2);
        $lettore = $this->utente();
        $id = $this->servizio->presta($copie[0], $lettore, $this->admin);
        self::$pdo->exec("UPDATE prestiti SET data_inizio = CURDATE() - INTERVAL 40 DAY, scadenza = CURDATE() - INTERVAL 10 DAY WHERE id = $id");

        $this->expectExceptionMessage('scaduti');
        $this->servizio->presta($copie[1], $lettore, $this->admin);
    }

    public function testUnPrestitoFallitoNonLasciaTracce(): void
    {
        [, [$copia]] = $this->libroConCopie();
        $disattivato = $this->utente();
        self::$pdo->exec("UPDATE utenti SET attivo = 0 WHERE id = $disattivato");

        try {
            $this->servizio->presta($copia, $disattivato, $this->admin);
            self::fail('Il prestito a un utente disattivato doveva essere rifiutato.');
        } catch (PrestitoNonPossibile) {
        }
        self::assertSame('disponibile', $this->disponibilita($copia));
        self::assertSame(0, (int) self::$pdo->query('SELECT COUNT(*) FROM prestiti')->fetchColumn());
    }

    public function testUc13LaRestituzioneRendeLaCopiaDisponibile(): void
    {
        [, [$copia]] = $this->libroConCopie();
        $id = $this->servizio->presta($copia, $this->utente(), $this->admin);

        $this->servizio->restituisci($id, statoConservazioneId: 3);

        self::assertSame('disponibile', $this->disponibilita($copia));
        self::assertSame(3, (int) self::$pdo->query("SELECT stato_conservazione_id FROM copie WHERE id = $copia")->fetchColumn());
        $this->expectExceptionMessage('già restituito');
        $this->servizio->restituisci($id);
    }

    public function testUc06EUc11RichiestaAccettataDiventaUnPrestito(): void
    {
        [$libro, [$copia]] = $this->libroConCopie();
        $lettore = $this->utente();

        $richiesta = $this->servizio->richiedi($libro, $lettore);
        $prestito = $this->servizio->accetta($richiesta, $copia, $this->admin);

        $r = self::$pdo->query("SELECT stato, prestito_id FROM richieste_prestito WHERE id = $richiesta")->fetch();
        self::assertSame(['stato' => 'accettata', 'prestito_id' => $prestito], $r);
        self::assertSame('in_prestito', $this->disponibilita($copia));
    }

    public function testUc06Flusso2bUnaSolaRichiestaInAttesaPerLibro(): void
    {
        [$libro] = $this->libroConCopie();
        $lettore = $this->utente();
        $this->servizio->richiedi($libro, $lettore);

        $this->expectExceptionMessage('già una richiesta');
        $this->servizio->richiedi($libro, $lettore);
    }

    public function testUc11LaCopiaDeveEssereDelLibroRichiesto(): void
    {
        [$libro] = $this->libroConCopie();
        [, [$altraCopia]] = $this->libroConCopie(1, 'Le città invisibili');
        $richiesta = $this->servizio->richiedi($libro, $this->utente());

        $this->expectExceptionMessage('non è del libro richiesto');
        $this->servizio->accetta($richiesta, $altraCopia, $this->admin);
    }

    public function testUc11Flusso2aRichiestaRifiutata(): void
    {
        [$libro] = $this->libroConCopie();
        $richiesta = $this->servizio->richiedi($libro, $this->utente());

        $this->servizio->rifiuta($richiesta, 'Libro riservato alla classe 3B');

        $r = self::$pdo->query("SELECT stato, motivo FROM richieste_prestito WHERE id = $richiesta")->fetch();
        self::assertSame(['stato' => 'rifiutata', 'motivo' => 'Libro riservato alla classe 3B'], $r);
        $this->expectExceptionMessage('già stata gestita');
        $this->servizio->accetta($richiesta, 1, $this->admin);
    }
}
