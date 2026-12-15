<?php

require_once __DIR__ . '/vendor/autoload.php';

use Firewwdev\Router\Dispatcher;
use Firewwdev\Router\Pager;
use Firewwdev\Router\Router;
use Firewwdev\Router\Http\Response;

class User
{

    public function oi()
    {
        return Response::html('oi tudo bem?');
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

Pager::page('home', __DIR__ . '/src/views/sitelegal.html');

Router::get('oi', [$user, 'oi']);
Router::get('oi', [$user, 'oi']);
Router::post('/post', [$user, 'post']);
Router::delete('/post', [$user, 'post']);
Router::patch('/post', [$user, 'post']);
Router::get('/nome/{nome}', [$user, 'nome']);

Dispatcher::dispatch();