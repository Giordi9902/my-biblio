<?php

declare(strict_types=1);

namespace MyBiblio\Domain;

/**
 * Validazione dei dati di un libro (UC-07). Logica pura: riceve un array, restituisce i dati
 * normalizzati e gli errori per campo. I controlli che servono il database (ISBN già presente,
 * codice di inventario duplicato) li fa il controller.
 */
final class ValidatoreLibro
{
    /** @var array<string, string> */
    private array $errori = [];

    /**
     * @param array<string, mixed> $in
     * @return array{libro: array<string, mixed>, contributi: list<array{autore_id: int, ruolo_id: int}>, copia: array<string, mixed>|null}
     */
    public function valida(array $in, bool $conCopia): array
    {
        $this->errori = [];
        $libro = [
            'titolo'       => $this->testo($in, 'titolo', 255, true),
            'sottotitolo'  => $this->testo($in, 'sottotitolo', 255),
            'descrizione'  => $this->testo($in, 'descrizione', 5000),
            'editore_id'   => $this->id($in, 'editore_id'),
            'categoria_id' => $this->id($in, 'categoria_id'),
            'lingua_id'    => $this->id($in, 'lingua_id'),
            'anno'         => $this->intero($in, 'anno', 1450, (int) date('Y') + 1),
            'pagine'       => $this->intero($in, 'pagine', 1, 20000),
            'isbn'         => null,
        ];
        $isbn = trim((string) ($in['isbn'] ?? ''));
        if ($isbn !== '') {
            $libro['isbn'] = Isbn::normalizza($isbn);
            if ($libro['isbn'] === null) {
                $this->errori['isbn'] = 'ISBN non valido: controlla le cifre (ISBN-10 o ISBN-13).';
            }
        }

        $contributi = [];
        $visti = [];
        foreach ((array) ($in['contributi'] ?? []) as $c) {
            $autore = filter_var($c['autore_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            $ruolo = filter_var($c['ruolo_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            if ($autore === false || $ruolo === false) {
                $this->errori['contributi'] = 'Ogni autore deve avere un ruolo.';
                continue;
            }
            if (isset($visti["$autore-$ruolo"])) { // RD-06
                $this->errori['contributi'] = 'Lo stesso autore compare due volte con lo stesso ruolo.';
                continue;
            }
            $visti["$autore-$ruolo"] = true;
            $contributi[] = ['autore_id' => $autore, 'ruolo_id' => $ruolo];
        }
        if ($contributi === [] && !isset($this->errori['contributi'])) {
            $this->errori['contributi'] = 'Indica almeno un autore.';
        }

        $copia = $conCopia ? $this->copia((array) ($in['copia'] ?? [])) : null;
        return ['libro' => $libro, 'contributi' => $contributi, 'copia' => $copia];
    }

    /**
     * I dati di una copia (UC-07 passo 4, UC-08).
     *
     * @param array<string, mixed> $in
     * @return array{codice_inventario: ?string, collocazione_id: ?int, stato_conservazione_id: ?int}
     */
    public function validaCopia(array $in): array
    {
        $this->errori = [];
        return $this->copia($in);
    }

    /** @return array<string, string> */
    public function errori(): array
    {
        return $this->errori;
    }

    /**
     * @param array<string, mixed> $in
     * @return array{codice_inventario: ?string, collocazione_id: ?int, stato_conservazione_id: ?int}
     */
    private function copia(array $in): array
    {
        return [
            'codice_inventario'      => $this->testo($in, 'codice_inventario', 30, true, 'copia.codice_inventario'),
            'collocazione_id'        => $this->id($in, 'collocazione_id', true, 'copia.collocazione_id'),
            'stato_conservazione_id' => $this->id($in, 'stato_conservazione_id', true, 'copia.stato_conservazione_id'),
        ];
    }

    /** @param array<string, mixed> $in */
    private function testo(array $in, string $campo, int $max, bool $obbligatorio = false, ?string $chiave = null): ?string
    {
        $v = trim((string) ($in[$campo] ?? ''));
        if ($v === '') {
            if ($obbligatorio) {
                $this->errori[$chiave ?? $campo] = 'Campo obbligatorio.';
            }
            return null;
        }
        if (mb_strlen($v) > $max) {
            $this->errori[$chiave ?? $campo] = "Al massimo $max caratteri.";
        }
        return $v;
    }

    /** @param array<string, mixed> $in */
    private function id(array $in, string $campo, bool $obbligatorio = false, ?string $chiave = null): ?int
    {
        $v = $in[$campo] ?? null;
        if ($v === null || $v === '') {
            if ($obbligatorio) {
                $this->errori[$chiave ?? $campo] = 'Scegli un valore.';
            }
            return null;
        }
        $id = filter_var($v, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($id === false) {
            $this->errori[$chiave ?? $campo] = 'Valore non valido.';
            return null;
        }
        return $id;
    }

    /** @param array<string, mixed> $in */
    private function intero(array $in, string $campo, int $min, int $max): ?int
    {
        $v = $in[$campo] ?? null;
        if ($v === null || $v === '') {
            return null;
        }
        $n = filter_var($v, FILTER_VALIDATE_INT, ['options' => ['min_range' => $min, 'max_range' => $max]]);
        if ($n === false) {
            $this->errori[$campo] = "Inserisci un numero fra $min e $max.";
            return null;
        }
        return $n;
    }
}
