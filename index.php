<?php

require_once __DIR__ . '/vendor/autoload.php';

use Firewwdev\Router\Router;
use Firewwdev\Router\RouteCollection;
use Firewwdev\Router\RouteMatcher;

class User
{

    public function oi()
    {
        return 'Requisição do tipo GET.';
    }

    public function nome(string $nome)
    {
        return "<h1>Olá, $nome.";
    }

    public function teste()
    {
        return 'Requisição do tipo POST.';
    }

}

$routeCollection = new RouteCollection();
$routeMatcher = new RouteMatcher();

$router = new Router(
    $routeCollection,
    $routeMatcher
);

$user = new User();

$router -> get('/oi', [$user, 'oi']);
$router -> post('/oi', [$user, 'teste']);
$router -> get('/nome/{nome}', [$user, 'nome']);

$router -> dispatch();