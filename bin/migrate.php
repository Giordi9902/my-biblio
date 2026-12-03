<?php

declare(strict_types=1);

/*
 * Esegue, in ordine, le migrazioni di database/migrations non ancora applicate.
 *   php bin/migrate.php            applica le migrazioni mancanti
 *   php bin/migrate.php --stato    elenca le migrazioni e il loro stato
 */

use MyBiblio\Core\Config;
use MyBiblio\Core\Database;
use MyBiblio\Core\Migrazioni;

require __DIR__ . '/../vendor/autoload.php';

Config::carica(dirname(__DIR__));
$migrazioni = new Migrazioni(Database::daConfig());

if (in_array('--stato', $argv, true)) {
    foreach ($migrazioni->stato() as $nome => $eseguita) {
        echo ($eseguita ? '  [x] ' : '  [ ] ') . $nome . "\n";
    }
    exit(0);
}
$applicate = $migrazioni->applica(fn (string $nome) => print("-> $nome\n"));
echo $applicate === [] ? "Nessuna migrazione da applicare.\n" : 'Applicate: ' . count($applicate) . "\n";
