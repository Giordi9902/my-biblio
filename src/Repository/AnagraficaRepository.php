<?php

declare(strict_types=1);

namespace MyBiblio\Repository;

use InvalidArgumentException;

/**
 * Le tabelle di supporto (autori, editori, categorie…): stesse operazioni, colonne diverse.
 * Il nome della tabella non arriva mai dall'utente così com'è: è una chiave di TIPI.
 */
final class AnagraficaRepository extends Repository
{
    /** tipo => [tabella, colonne modificabili, ordinamento] */
    public const TIPI = [
        'autori'       => ['autori', ['nome', 'cognome', 'note'], 'cognome, nome'],
        'editori'      => ['editori', ['nome'], 'nome'],
        'categorie'    => ['categorie', ['nome', 'codice_dewey'], 'nome'],
        'lingue'       => ['lingue', ['nome', 'codice_iso'], 'nome'],
        'biblioteche'  => ['biblioteche', ['nome', 'indirizzo'], 'nome'],
        'collocazioni' => ['collocazioni', ['biblioteca_id', 'nome'], 'biblioteca_id, nome'],
        'ruoli_contributo'    => ['ruoli_contributo', ['nome'], 'id'],
        'stati_conservazione' => ['stati_conservazione', ['nome'], 'id'],
    ];

    /** @return list<array<string, mixed>> */
    public function elenco(string $tipo): array
    {
        [$tabella, , $ordine] = $this->tipo($tipo);
        if ($tipo === 'collocazioni') {
            return $this->pdo->query(
                'SELECT c.id, c.biblioteca_id, c.nome, b.nome AS biblioteca
                 FROM collocazioni c JOIN biblioteche b ON b.id = c.biblioteca_id
                 ORDER BY b.nome, c.nome'
            )->fetchAll();
        }
        return $this->pdo->query("SELECT * FROM $tabella ORDER BY $ordine")->fetchAll();
    }

    /** @param array<string, mixed> $dati */
    public function salva(string $tipo, array $dati, ?int $id = null): int
    {
        [$tabella, $colonne] = $this->tipo($tipo);
        $valori = [];
        foreach ($colonne as $col) {
            $v = $dati[$col] ?? null;
            $valori[$col] = ($v === '' ? null : $v);
        }
        if ($id === null) {
            $segnaposto = implode(', ', array_map(fn ($c) => ":$c", $colonne));
            $sql = "INSERT INTO $tabella (" . implode(', ', $colonne) . ") VALUES ($segnaposto)";
            $this->pdo->prepare($sql)->execute($valori);
            return (int) $this->pdo->lastInsertId();
        }
        $set = implode(', ', array_map(fn ($c) => "$c = :$c", $colonne));
        $this->pdo->prepare("UPDATE $tabella SET $set WHERE id = :id")->execute($valori + ['id' => $id]);
        return $id;
    }

    public function elimina(string $tipo, int $id): void
    {
        [$tabella] = $this->tipo($tipo);
        $this->pdo->prepare("DELETE FROM $tabella WHERE id = ?")->execute([$id]);
    }

    /** @return array{0: string, 1: list<string>, 2: string} */
    private function tipo(string $tipo): array
    {
        return self::TIPI[$tipo] ?? throw new InvalidArgumentException("Anagrafica sconosciuta: $tipo");
    }
}
