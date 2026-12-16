<?php

declare(strict_types=1);

use Bramus\Router\Router;
use MyBiblio\Core\Config;
use MyBiblio\Core\Container;
use MyBiblio\Core\Database;
use MyBiblio\Core\Log;
use MyBiblio\Http\Risposta;
use MyBiblio\Http\Auth;
use MyBiblio\Http\Csrf;
use MyBiblio\Http\Sessione;

require __DIR__ . '/../vendor/autoload.php';

Config::carica(dirname(__DIR__));

if (Config::sviluppo() && class_exists(\Whoops\Run::class)) {
    (new \Whoops\Run())->pushHandler(new \Whoops\Handler\PrettyPageHandler())->register();
} else {
    // In produzione l'errore finisce nel log, l'utente vede un messaggio generico (niente stack trace).
    ini_set('display_errors', '0');
    set_exception_handler(static function (Throwable $e): void {
        Log::logger()->error($e->getMessage(), ['eccezione' => $e]);
        if (!headers_sent()) {
            Risposta::errore(500, 'Si è verificato un errore. Riprova fra qualche minuto.');
        }
    });
}

Container::imposta(new Container(Database::daConfig(...)));
Sessione::avvia();
if (($id = Sessione::idUtente()) !== null) {
    Sessione::allinea(Container::app()->utenti()->trova($id)); // ruolo e stato letti a ogni richiesta
}

$router = new Router();
$router->setNamespace('MyBiblio\Controller');

// Ogni richiesta che modifica dati deve portare il token CSRF.
$router->before('POST|PUT|PATCH|DELETE', '/.*', Csrf::middleware());

// Regole di accesso: tutte qui, prima delle rotte. I controller non controllano i ruoli.
$admin = Auth::ruolo('admin');
$router->before('GET|POST', '/admin(/.*)?', $admin);
$router->before('GET|POST|PUT|PATCH|DELETE', '/api/admin(/.*)?', $admin);
$router->before('GET', '/libri/nuovo', $admin);
$router->before('GET', '/libri/\d+/modifica', $admin);
$router->before('POST|PUT|PATCH|DELETE', '/api/libri(/.*)?', $admin); // la lettura resta pubblica
$lettore = Auth::ruolo('admin', 'base');
$router->before('GET', '/prestiti', $lettore);
$router->before('POST', '/libri/\d+/richiesta', $lettore);

$router->get('/', 'HomeController@index');

// Autenticazione (UC-03, UC-04)
$router->get('/login', 'AuthController@mostraLogin');
$router->post('/login', 'AuthController@login');
$router->post('/logout', 'AuthController@logout');
$router->get('/registrazione', 'AuthController@mostraRegistrazione');
$router->post('/registrazione', 'AuthController@registra');
$router->get('/password/recupero', 'AuthController@mostraRecupero');
$router->post('/password/recupero', 'AuthController@recupero');
$router->get('/password/([0-9a-f]{64})', 'AuthController@mostraImpostaPassword');
$router->post('/password/([0-9a-f]{64})', 'AuthController@impostaPassword');

// Catalogo (UC-01, UC-02, UC-07, UC-08)
$router->get('/libri', 'CatalogoController@index');
$router->get('/libri/nuovo', 'LibroController@nuovo');
$router->get('/libri/(\d+)', 'CatalogoController@scheda');
$router->get('/libri/(\d+)/modifica', 'LibroController@modifica');

$router->get('/api/libri', 'LibroApiController@elenco');
$router->get('/api/libri/(\d+)', 'LibroApiController@dettaglio');
$router->post('/api/libri', 'LibroApiController@crea');
$router->post('/api/libri/(\d+)', 'LibroApiController@aggiorna');
$router->delete('/api/libri/(\d+)', 'LibroApiController@elimina');
$router->post('/api/libri/(\d+)/copie', 'LibroApiController@aggiungiCopia');

// Prestiti (UC-05, UC-06, UC-11..UC-14)
$router->get('/prestiti', 'PrestitoController@miei');
$router->post('/libri/(\d+)/richiesta', 'PrestitoController@richiedi');
$router->get('/admin/prestiti', 'PrestitoController@admin');
$router->get('/api/admin/prestiti', 'PrestitoApiController@inCorso');
$router->post('/api/admin/prestiti', 'PrestitoApiController@presta');
$router->post('/api/admin/prestiti/(\d+)/restituzione', 'PrestitoApiController@restituisci');
$router->get('/api/admin/prestiti/richieste', 'PrestitoApiController@richieste');
$router->post('/api/admin/prestiti/richieste/(\d+)/accetta', 'PrestitoApiController@accetta');
$router->post('/api/admin/prestiti/richieste/(\d+)/rifiuta', 'PrestitoApiController@rifiuta');
$router->get('/api/admin/prestiti/lettori', 'PrestitoApiController@lettori');
$router->get('/api/admin/prestiti/copie', 'PrestitoApiController@copie');

// Amministrazione (UC-09)
$router->get('/admin', 'AdminController@index');
$tipi = '(' . \MyBiblio\Controller\AnagraficaApiController::TIPI . ')';
$router->get("/api/admin/$tipi", 'AnagraficaApiController@elenco');
$router->post("/api/admin/$tipi", 'AnagraficaApiController@crea');
$router->post("/api/admin/$tipi/(\\d+)", 'AnagraficaApiController@aggiorna');
$router->delete("/api/admin/$tipi/(\\d+)", 'AnagraficaApiController@elimina');

// Utenti (UC-10)
$router->get('/admin/utenti', 'AdminController@utenti');
$router->get('/api/admin/utenti', 'UtenteApiController@elenco');
$router->post('/api/admin/utenti', 'UtenteApiController@crea');
$router->post('/api/admin/utenti/(\d+)', 'UtenteApiController@aggiorna');
$router->post('/api/admin/utenti/(\d+)/link', 'UtenteApiController@reinviaLink');

// Pagina 404 come ultima rotta, per tutti i metodi. Con set404() bramus/router 1.6 legge le rotte
// del metodo senza controllare che esistano: un PUT o un OPTIONS su un'URL sconosciuta dava 500.
$router->all('/.*', 'HomeController@nonTrovato');
$router->run();
