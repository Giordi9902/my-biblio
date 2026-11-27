<?php

declare(strict_types=1);

namespace MyBiblio\Controller;

/**
 * Area di amministrazione. L'accesso è controllato in public/index.php (solo ruolo admin).
 */
final class AdminController extends Controller
{
    public function index(): void
    {
        $this->render('admin/index', [
            'titolo' => 'Amministrazione',
            'stili' => ['/assets/vendor/datatables/dataTables.bootstrap5.min.css'],
            'script' => [
                '/assets/vendor/jquery/jquery.min.js', // richiesto dallo stile Bootstrap di DataTables
                '/assets/vendor/datatables/dataTables.min.js',
                '/assets/vendor/datatables/dataTables.bootstrap5.min.js',
                '/assets/js/admin.js',
            ],
        ]);
    }

    public function utenti(): void
    {
        $this->render('admin/utenti', ['titolo' => 'Utenti', 'script' => ['/assets/js/utenti.js']]);
    }
}
