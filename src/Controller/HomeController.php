<?php

declare(strict_types=1);

namespace MyBiblio\Controller;

final class HomeController extends Controller
{
    public function index(): void
    {
        $this->render('home', ['titolo' => 'Benvenuto']);
    }

    public function nonTrovato(): void
    {
        $this->render('errori/404', ['titolo' => 'Pagina non trovata'], 404);
    }
}
