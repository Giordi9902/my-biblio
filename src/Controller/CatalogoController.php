<?php

declare(strict_types=1);

namespace MyBiblio\Controller;

use MyBiblio\Domain\Isbn;
use MyBiblio\Http\Sessione;
use MyBiblio\Repository\AnagraficaRepository;
use MyBiblio\Repository\CopiaRepository;
use MyBiblio\Repository\LibroRepository;

/**
 * UC-01 Cercare nel catalogo, UC-02 Consultare la scheda di un libro. Pagine pubbliche.
 */
final class CatalogoController extends Controller
{
    public function index(): void
    {
        $q = trim((string) ($_GET['q'] ?? ''));
        $categoria = filter_var($_GET['categoria'] ?? null, FILTER_VALIDATE_INT) ?: null;
        // Un ISBN scritto con i trattini (o in formato ISBN-10) si cerca in forma normalizzata.
        $ricerca = Isbn::normalizza($q) ?? $q;
        $this->render('libri/catalogo', [
            'titolo' => 'Catalogo',
            'libri' => LibroRepository::cerca($ricerca, $categoria),
            'categorie' => AnagraficaRepository::elenco('categorie'),
            'q' => $q,
            'categoria' => $categoria,
        ]);
    }

    public function scheda(string $id): void
    {
        $libro = LibroRepository::trova((int) $id);
        if ($libro === null) {
            $this->render('errori/404', ['titolo' => 'Libro non trovato'], 404);
            return;
        }
        $dati = ['titolo' => $libro['titolo'], 'libro' => $libro];
        if (Sessione::ruolo() === 'admin') {
            $dati += [
                'collocazioni' => AnagraficaRepository::elenco('collocazioni'),
                'stati' => AnagraficaRepository::elenco('stati_conservazione'),
                'inventario' => CopiaRepository::prossimoInventario(),
                'script' => ['/assets/js/scheda.js'],
            ];
        }
        $this->render('libri/scheda', $dati);
    }
}
