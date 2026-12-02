<?php

require_once __DIR__ . '/vendor/autoload.php';

use Firewwdev\Router\Router;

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

$router = new Router();
$user = new User();

$router -> get('/oi', [$user, 'oi']);
$router -> post('/oi', [$user, 'teste']);
$router -> get('/nome/{nome}', [$user, 'nome']);

$router -> dispatch();