<?php

declare(strict_types=1);

namespace MyBiblio\Tests\Integrazione;

use MyBiblio\Core\Config;
use MyBiblio\Core\Database;
use MyBiblio\Core\Migrazioni;
use PDO;
use PHPUnit\Framework\TestCase;

/**
 * Base dei test di integrazione: un database di prova vero (DB_DATABASE=biblio_test).
 * Lo schema si ricrea una volta per esecuzione; prima di ogni test si svuotano le tabelle dei dati
 * (le tabelle di lookup della migrazione 002 restano).
 */
abstract class DatabaseTestCase extends TestCase
{
    protected static PDO $pdo;
    private static bool $schemaPronto = false;

    private const TABELLE_DATI = ['richieste_prestito', 'prestiti', 'token_password', 'copie', 'contributi', 'libri',
        'collocazioni', 'biblioteche', 'autori', 'editori', 'categorie', 'utenti'];

    public static function setUpBeforeClass(): void
    {
        if (!str_ends_with((string) Config::get('DB_DATABASE'), '_test')) {
            self::fail('I test di integrazione cancellano i dati: usa un database che finisce con _test.');
        }
        self::$pdo = Database::daConfig();
        if (!self::$schemaPronto) {
            self::$pdo->exec('SET FOREIGN_KEY_CHECKS = 0');
            foreach (self::$pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN) as $tabella) {
                self::$pdo->exec("DROP TABLE `$tabella`");
            }
            self::$pdo->exec('SET FOREIGN_KEY_CHECKS = 1');
            (new Migrazioni(self::$pdo))->applica();
            self::$schemaPronto = true;
        }
    }

    protected function setUp(): void
    {
        self::$pdo->exec('SET FOREIGN_KEY_CHECKS = 0');
        foreach (self::TABELLE_DATI as $tabella) {
            self::$pdo->exec("DELETE FROM $tabella"); // più veloce di TRUNCATE su tabelle piccole
        }
        self::$pdo->exec('SET FOREIGN_KEY_CHECKS = 1');
    }

    /** @param array<string, mixed> $riga */
    protected function inserisci(string $tabella, array $riga): int
    {
        $colonne = implode(', ', array_keys($riga));
        $segnaposto = implode(', ', array_fill(0, count($riga), '?'));
        self::$pdo->prepare("INSERT INTO $tabella ($colonne) VALUES ($segnaposto)")->execute(array_values($riga));
        return (int) self::$pdo->lastInsertId();
    }

    protected function utente(string $nome = 'Mario', string $ruolo = 'base'): int
    {
        static $n = 0;
        $n++;
        return $this->inserisci('utenti', ['numero_tessera' => "T-TEST-$n", 'nome' => $nome, 'cognome' => 'Rossi',
            'email' => strtolower($nome) . "$n@example.org", 'ruolo_id' => $ruolo === 'admin' ? 1 : 2]);
    }

    /**
     * Un libro con un autore e $copie copie disponibili.
     *
     * @return array{0: int, 1: list<int>} [libroId, [copiaId…]]
     */
    protected function libroConCopie(int $copie = 1, string $titolo = 'Il nome della rosa'): array
    {
        static $inventario = 0;
        $collocazione = (int) self::$pdo->query('SELECT id FROM collocazioni LIMIT 1')->fetchColumn();
        if ($collocazione === 0) {
            $biblioteca = $this->inserisci('biblioteche', ['nome' => 'Casa']);
            $collocazione = $this->inserisci('collocazioni', ['biblioteca_id' => $biblioteca, 'nome' => 'Scaffale A']);
        }
        $libro = $this->inserisci('libri', ['titolo' => $titolo]);
        $autore = $this->inserisci('autori', ['nome' => 'Umberto', 'cognome' => 'Eco']);
        $this->inserisci('contributi', ['libro_id' => $libro, 'autore_id' => $autore, 'ruolo_id' => 1]);
        $id = [];
        for ($i = 0; $i < $copie; $i++) {
            $inventario++;
            $id[] = $this->inserisci('copie', ['libro_id' => $libro, 'codice_inventario' => sprintf('INV-%04d', $inventario),
                'collocazione_id' => $collocazione, 'stato_conservazione_id' => 2]);
        }
        return [$libro, $id];
    }
}
