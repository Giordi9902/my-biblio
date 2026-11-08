<?php

declare(strict_types=1);

use Bramus\Router\Router;
use MyBiblio\Core\Config;

require __DIR__ . '/../vendor/autoload.php';

Config::carica(dirname(__DIR__));

if (Config::sviluppo() && class_exists(\Whoops\Run::class)) {
    (new \Whoops\Run())->pushHandler(new \Whoops\Handler\PrettyPageHandler())->register();
}

$router = new Router();
$router->setNamespace('MyBiblio\Controller');

$router->get('/', 'HomeController@index');

$router->set404('HomeController@nonTrovato');
$router->run();
