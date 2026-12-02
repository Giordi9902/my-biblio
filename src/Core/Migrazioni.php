<?php

declare(strict_types=1);

namespace MyBiblio\Core;

use PDO;

/**
 * Applica, in ordine, i file di database/migrations non ancora eseguiti.
 * Usato da bin/migrate.php e dai test di integrazione.
 */
final class Migrazioni
{
    private const CARTELLA = __DIR__ . '/../../database/migrations';

    public function __construct(private readonly PDO $pdo)
    {
        $this->pdo->exec('CREATE TABLE IF NOT EXISTS migrazioni (
            nome VARCHAR(190) NOT NULL PRIMARY KEY,
            eseguita_il TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci');
    }

    /** @return array<string, bool> nome del file => già eseguita */
    public function stato(): array
    {
        $eseguite = $this->pdo->query('SELECT nome FROM migrazioni')->fetchAll(PDO::FETCH_COLUMN);
        $stato = [];
        foreach ($this->file() as $percorso) {
            $stato[basename($percorso)] = in_array(basename($percorso), $eseguite, true);
        }
        return $stato;
    }

    /** @return list<string> le migrazioni applicate ora */
    public function applica(?callable $avviso = null): array
    {
        $applicate = [];
        foreach ($this->stato() as $nome => $eseguita) {
            if ($eseguita) {
                continue;
            }
            $avviso && $avviso($nome);
            // MySQL esegue ogni istruzione DDL con un commit implicito: niente transazione possibile.
            foreach (preg_split('/;\s*$/m', (string) file_get_contents(self::CARTELLA . '/' . $nome)) ?: [] as $istruzione) {
                $istruzione = trim((string) preg_replace('/^\s*--.*$/m', '', $istruzione));
                if ($istruzione !== '') {
                    $this->pdo->exec($istruzione);
                }
            }
            $this->pdo->prepare('INSERT INTO migrazioni (nome) VALUES (?)')->execute([$nome]);
            $applicate[] = $nome;
        }
        return $applicate;
    }

    /** @return list<string> */
    private function file(): array
    {
        $file = glob(self::CARTELLA . '/*.sql') ?: [];
        sort($file);
        return $file;
    }
}
