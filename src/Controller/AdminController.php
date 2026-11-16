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
        $this->render('admin/index', ['titolo' => 'Amministrazione']);
    }
}
