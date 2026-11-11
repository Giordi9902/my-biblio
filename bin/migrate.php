<?php

declare(strict_types=1);

/*
 * Esegue, in ordine, le migrazioni di database/migrations non ancora applicate.
 *   php bin/migrate.php            applica le migrazioni mancanti
 *   php bin/migrate.php --stato    elenca le migrazioni e il loro stato
 */

use MyBiblio\Core\Config;
use MyBiblio\Core\Database;

require __DIR__ . '/../vendor/autoload.php';

Config::carica(dirname(__DIR__));
$pdo = Database::connessione();

$pdo->exec('CREATE TABLE IF NOT EXISTS migrazioni (
    nome VARCHAR(190) NOT NULL PRIMARY KEY,
    eseguita_il TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci');

$eseguite = $pdo->query('SELECT nome FROM migrazioni')->fetchAll(PDO::FETCH_COLUMN);
$file = glob(__DIR__ . '/../database/migrations/*.sql') ?: [];
sort($file);

$soloStato = in_array('--stato', $argv, true);
$applicate = 0;
foreach ($file as $percorso) {
    $nome = basename($percorso);
    if (in_array($nome, $eseguite, true)) {
        $soloStato && print("  [x] $nome\n");
        continue;
    }
    if ($soloStato) {
        echo "  [ ] $nome\n";
        continue;
    }
    echo "-> $nome\n";
    // MySQL esegue ogni istruzione DDL con un commit implicito: niente transazione possibile.
    foreach (preg_split('/;\s*$/m', (string) file_get_contents($percorso)) as $istruzione) {
        $istruzione = trim(preg_replace('/^\s*--.*$/m', '', $istruzione) ?? '');
        if ($istruzione !== '') {
            $pdo->exec($istruzione);
        }
    }
    $pdo->prepare('INSERT INTO migrazioni (nome) VALUES (?)')->execute([$nome]);
    $applicate++;
}
$soloStato || print($applicate === 0 ? "Nessuna migrazione da applicare.\n" : "Applicate: $applicate\n");
