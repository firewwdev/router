<?php

require_once __DIR__ . '/vendor/autoload.php';

use Firewwdev\Router\Router;
use Firewwdev\Router\RouteCollection;
use Firewwdev\Router\RouteMatcher;

class User
{

    public function get()
    {
        return 'Requisição do tipo GET.';
    }

    public function post()
    {
        return 'Requisição do tipo POST.';
    }


    public function nome(string $nome)
    {
        return "<h1>Olá, $nome.";
    }

}

$routeCollection = new RouteCollection();
$routeMatcher = new RouteMatcher();

$router = new Router(
    $routeCollection,
    $routeMatcher
);

$user = new User();

$router -> get('/get', [$user, 'get']);
$router -> post('/post', [$user, 'post']);
$router -> get('/nome/{nome}', [$user, 'nome']);

echo $router -> dispatch();