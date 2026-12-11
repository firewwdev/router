<?php

require_once __DIR__ . '/vendor/autoload.php';

use Firewwdev\Router\Router;
use Firewwdev\Router\Pager;
use Firewwdev\Router\Dispatcher;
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

$user = new User();

new Pager();
new Router();
new Dispatcher();

Pager::page('/home', __DIR__ . '/src/views/sitelegal.html');
Router::get('/get', [$user, 'get']);
Router::post('/post', [$user, 'post']);
Router::get('/nome/{nome}', [$user, 'nome']);
Dispatcher::dispatch();