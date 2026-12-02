<?php

declare(strict_types=1);

namespace MyBiblio\Controller;


/**
 * UC-07 Catalogare un libro: le pagine del form (il salvataggio passa dall'API).
 */
final class LibroController extends Controller
{
    public function nuovo(): void
    {
        $this->form(null);
    }

    public function modifica(string $id): void
    {
        $libro = $this->app->libri()->trova((int) $id);
        if ($libro === null) {
            $this->render('errori/404', ['titolo' => 'Libro non trovato'], 404);
            return;
        }
        $this->form($libro);
    }

    /** @param array<string, mixed>|null $libro */
    private function form(?array $libro): void
    {
        $liste = [];
        foreach (['autori', 'editori', 'categorie', 'lingue', 'collocazioni', 'ruoli_contributo', 'stati_conservazione'] as $tipo) {
            $liste[$tipo] = $this->app->anagrafiche()->elenco($tipo);
        }
        $this->render('libri/form', [
            'titolo' => $libro === null ? 'Nuovo libro' : 'Modifica: ' . $libro['titolo'],
            'libro' => $libro,
            'liste' => $liste,
            'inventario' => $this->app->copie()->prossimoInventario(),
            'script' => ['/assets/js/libro-form.js'],
        ]);
    }
}
