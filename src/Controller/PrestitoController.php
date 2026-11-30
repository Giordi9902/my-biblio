<?php

declare(strict_types=1);

namespace MyBiblio\Controller;

use MyBiblio\Core\Config;
use MyBiblio\Domain\PrestitoNonPossibile;
use MyBiblio\Domain\RegolePrestito;
use MyBiblio\Domain\ServizioPrestiti;
use MyBiblio\Http\Sessione;
use MyBiblio\Repository\AnagraficaRepository;
use MyBiblio\Repository\PrestitoRepository;
use MyBiblio\Repository\RichiestaRepository;

/**
 * Le pagine dei prestiti: UC-05 (lettore), UC-06 (richiesta), pagina dell'amministratore.
 */
final class PrestitoController extends Controller
{
    public static function servizio(): ServizioPrestiti
    {
        return new ServizioPrestiti(new RegolePrestito(
            (int) Config::get('PRESTITO_GIORNI', '30'),
            (int) Config::get('PRESTITO_MASSIMO', '3'),
        ));
    }

    /** UC-05 Consultare i propri prestiti. */
    public function miei(): void
    {
        $id = (int) Sessione::idUtente();
        $this->render('prestiti/miei', [
            'titolo' => 'I miei prestiti',
            'prestiti' => PrestitoRepository::perUtente($id),
            'richieste' => RichiestaRepository::perUtente($id),
        ]);
    }

    /** UC-06 Richiedere un prestito (form dalla scheda del libro, funziona anche senza JavaScript). */
    public function richiedi(string $libroId): void
    {
        try {
            self::servizio()->richiedi((int) $libroId, (int) Sessione::idUtente());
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
            'stati' => AnagraficaRepository::elenco('stati_conservazione'),
            'giorni' => (int) Config::get('PRESTITO_GIORNI', '30'),
            'script' => ['/assets/js/prestiti.js'],
        ]);
    }
}
