<?php

declare(strict_types=1);

use Bramus\Router\Router;
use MyBiblio\Core\Config;
use MyBiblio\Http\Auth;
use MyBiblio\Http\Csrf;
use MyBiblio\Http\Sessione;

require __DIR__ . '/../vendor/autoload.php';

Config::carica(dirname(__DIR__));

if (Config::sviluppo() && class_exists(\Whoops\Run::class)) {
    (new \Whoops\Run())->pushHandler(new \Whoops\Handler\PrettyPageHandler())->register();
}

Sessione::avvia();

$router = new Router();
$router->setNamespace('MyBiblio\Controller');

// Ogni richiesta che modifica dati deve portare il token CSRF.
$router->before('POST|PUT|PATCH|DELETE', '/.*', Csrf::middleware());

// Regole di accesso: tutte qui, prima delle rotte. I controller non controllano i ruoli.
$admin = Auth::ruolo('admin');
$router->before('GET|POST', '/admin(/.*)?', $admin);
$router->before('GET|POST|PUT|PATCH|DELETE', '/api/admin(/.*)?', $admin);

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

$router->get('/admin', 'AdminController@index');

$router->set404('HomeController@nonTrovato');
$router->run();
