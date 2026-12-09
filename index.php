<?php

require_once __DIR__ . '/vendor/autoload.php';

use Firewwdev\Router\Router;
use Firewwdev\Router\Pager;
use Firewwdev\Router\Http\Response;

class User
{

    public function get()
    {
        return Response::json(['message' => 'ta maluco']);
    }

    public function post(): Response
    {
        return Response::html('Requisição do tipo POST.');
    }


    public function nome(string $nome): Response
    {
        return Response::html(
            '<h1>Olá, ' . htmlspecialchars($nome, ENT_QUOTES, 'UTF-8') . '.</h1>'
        );
    }

}

$pager = new Pager();
$router = new Router();

$user = new User();

$pager -> page('/home', '<h1>Hello World</h1>');

$router -> get('/get', [$user, 'get']);
$router -> post('/post', [$user, 'post']);
$router -> get('/nome/{nome}', [$user, 'nome']);
$router -> dispatch();