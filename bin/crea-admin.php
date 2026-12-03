<?php

declare(strict_types=1);

/*
 * Crea un amministratore e stampa il link per impostare la password.
 *   php bin/crea-admin.php email@esempio.it Nome Cognome
 */

use MyBiblio\Core\Config;
use MyBiblio\Core\Database;
use MyBiblio\Repository\TokenRepository;
use MyBiblio\Repository\UtenteRepository;

require __DIR__ . '/../vendor/autoload.php';

if ($argc < 4) {
    fwrite(STDERR, "Uso: php bin/crea-admin.php email nome cognome\n");
    exit(1);
}
Config::carica(dirname(__DIR__));
[, $email, $nome, $cognome] = $argv;
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    fwrite(STDERR, "Email non valida: $email\n");
    exit(1);
}
$pdo = Database::daConfig();
$id = (new UtenteRepository($pdo))->crea(['nome' => $nome, 'cognome' => $cognome, 'email' => $email], null, 'admin');
$link = rtrim((string) Config::get('APP_URL', 'http://localhost:8000'), '/') . '/password/' . (new TokenRepository($pdo))->crea($id);
echo "Amministratore creato (id $id). Imposta la password entro 48 ore:\n$link\n";
