<?php

require_once __DIR__ . '/vendor/autoload.php';

use Firewwdev\Router\Router;
use Firewwdev\Router\RouteCollection;
use Firewwdev\Router\RouteMatcher;
use Firewwdev\Router\Response;

class User
{

    public function get()
    {
        return Response::json(['message' => 'ta maluco']);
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

$router -> dispatch();