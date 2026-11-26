<?php

declare(strict_types=1);

namespace MyBiblio\Controller;

use MyBiblio\Http\Risposta;

final class HomeController extends Controller
{
    public function index(): void
    {
        $this->render('home', ['titolo' => 'Benvenuto']);
    }

    public function nonTrovato(): void
    {
        if (Risposta::richiestaApi()) {
            Risposta::errore(404, 'Risorsa inesistente.');
            return;
        }
        $this->render('errori/404', ['titolo' => 'Pagina non trovata'], 404);
    }
}
