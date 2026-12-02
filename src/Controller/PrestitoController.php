<?php

declare(strict_types=1);

namespace MyBiblio\Controller;

use MyBiblio\Core\Config;
use MyBiblio\Domain\PrestitoNonPossibile;
use MyBiblio\Http\Sessione;

/**
 * Le pagine dei prestiti: UC-05 (lettore), UC-06 (richiesta), pagina dell'amministratore.
 */
final class PrestitoController extends Controller
{
    /** UC-05 Consultare i propri prestiti. */
    public function miei(): void
    {
        $id = (int) Sessione::idUtente();
        $this->render('prestiti/miei', [
            'titolo' => 'I miei prestiti',
            'prestiti' => $this->app->prestiti()->perUtente($id),
            'richieste' => $this->app->richieste()->perUtente($id),
        ]);
    }

    /** UC-06 Richiedere un prestito (form dalla scheda del libro, funziona anche senza JavaScript). */
    public function richiedi(string $libroId): void
    {
        try {
            $this->app->servizioPrestiti()->richiedi((int) $libroId, (int) Sessione::idUtente());
            Sessione::flash('success', 'Richiesta inviata: la trovi in «I miei prestiti».');
        } catch (PrestitoNonPossibile $e) {
            Sessione::flash('warning', $e->getMessage());
        }
        $this->redirect('/libri/' . (int) $libroId);
    }

    /** Pagina dell'amministratore: richieste, prestiti in corso e scaduti (UC-11..UC-14). */
    public function admin(): void
    {
        $this->render('prestiti/admin', [
            'titolo' => 'Prestiti',
            'stati' => $this->app->anagrafiche()->elenco('stati_conservazione'),
            'giorni' => (int) Config::get('PRESTITO_GIORNI', '30'),
            'script' => ['/assets/js/prestiti.js'],
        ]);
    }
}
