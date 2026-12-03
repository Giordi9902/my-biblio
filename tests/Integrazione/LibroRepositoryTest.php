<?php

declare(strict_types=1);

namespace MyBiblio\Tests\Integrazione;

use MyBiblio\Core\ErroreDb;
use MyBiblio\Repository\AnagraficaRepository;
use MyBiblio\Repository\LibroRepository;
use PDOException;

final class LibroRepositoryTest extends DatabaseTestCase
{
    private LibroRepository $libri;

    protected function setUp(): void
    {
        parent::setUp();
        $this->libri = new LibroRepository(self::$pdo);
    }

    /** @return array{0: array<string, mixed>, 1: list<array{autore_id: int, ruolo_id: int}>, 2: array<string, mixed>} */
    private function datiLibro(string $inventario = 'INV-0100'): array
    {
        $autore = $this->inserisci('autori', ['nome' => 'Italo', 'cognome' => 'Calvino']);
        $biblioteca = $this->inserisci('biblioteche', ['nome' => 'Casa ' . $inventario]);
        $collocazione = $this->inserisci('collocazioni', ['biblioteca_id' => $biblioteca, 'nome' => 'Scaffale B']);
        return [
            ['titolo' => 'Le città invisibili', 'isbn' => '9788804668237'],
            [['autore_id' => $autore, 'ruolo_id' => 1]],
            ['codice_inventario' => $inventario, 'collocazione_id' => $collocazione, 'stato_conservazione_id' => 1],
        ];
    }

    public function testUc07SalvaLibroContributiECopia(): void
    {
        [$libro, $contributi, $copia] = $this->datiLibro();

        $id = $this->libri->salva($libro, $contributi, $copia);

        $salvato = $this->libri->trova($id);
        self::assertNotNull($salvato);
        self::assertSame('Calvino', $salvato['contributi'][0]['cognome']);
        self::assertSame('INV-0100', $salvato['copie'][0]['codice_inventario']);
        self::assertSame('disponibile', $salvato['copie'][0]['disponibilita']);
    }

    public function testUc07Flusso6aSeLaCopiaFallisceNonRestaNiente(): void
    {
        [$libro, $contributi, $copia] = $this->datiLibro();
        [, [$esistente]] = $this->libroConCopie();
        $copia['codice_inventario'] = self::$pdo->query("SELECT codice_inventario FROM copie WHERE id = $esistente")->fetchColumn();

        try {
            $this->libri->salva($libro, $contributi, $copia);
            self::fail('Il codice di inventario duplicato doveva far fallire il salvataggio.');
        } catch (PDOException $e) {
            self::assertSame(ErroreDb::DUPLICATO, ErroreDb::codice($e));
        }
        self::assertNull($this->libri->idPerIsbn('9788804668237'));
        self::assertSame(1, (int) self::$pdo->query('SELECT COUNT(*) FROM libri')->fetchColumn());
    }

    public function testUc01SiCercaPerTitoloAutoreEIsbn(): void
    {
        [$libro, $contributi, $copia] = $this->datiLibro();
        $this->libri->salva($libro, $contributi, $copia);
        $this->libroConCopie();

        self::assertCount(1, $this->libri->cerca('città'));
        self::assertCount(1, $this->libri->cerca('calvino'));
        self::assertCount(1, $this->libri->cerca('9788804668237'));
        self::assertCount(2, $this->libri->cerca(''));
        self::assertSame(1, (int) $this->libri->cerca('calvino')[0]['disponibili']);
    }

    public function testUnLibroConStoricoDiPrestitiNonSiElimina(): void
    {
        [$libro, [$copia]] = $this->libroConCopie();
        $admin = $this->utente('Anna', 'admin');
        $this->inserisci('prestiti', ['copia_id' => $copia, 'utente_id' => $this->utente(), 'data_inizio' => '2026-10-01',
            'scadenza' => '2026-10-31', 'restituito_il' => '2026-10-20', 'registrato_da' => $admin]);

        self::assertFalse($this->libri->elimina($libro));
        self::assertTrue($this->libri->elimina($this->libroConCopie(1, 'Senza prestiti')[0]));
    }

    public function testRd08UnEditoreInUsoNonSiElimina(): void
    {
        $anagrafiche = new AnagraficaRepository(self::$pdo);
        $editore = $anagrafiche->salva('editori', ['nome' => 'Einaudi']);
        $this->inserisci('libri', ['titolo' => 'La storia', 'editore_id' => $editore]);

        try {
            $anagrafiche->elimina('editori', $editore);
            self::fail('Un editore in uso doveva essere protetto.');
        } catch (PDOException $e) {
            self::assertSame(ErroreDb::IN_USO, ErroreDb::codice($e));
        }
    }
}
