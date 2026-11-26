<?php

require_once __DIR__ . '/vendor/autoload.php';

use Firewwdev\Router\Router;

class User
{

    public function helloWorld()
    {
        return '<h1>Hello World</h1>';
    }

    public function helloUser(int $id)
    {
        return 'Hello';
    }

}

$router = new Router();

$user = new User();

//$router -> get('/home', fn() => 'Hello world!');
//$router -> get('/hello', [$user, 'helloWorld']);
$router -> get('/usuario/{id}', [$user, 'helloUser']);

echo '<pre>';
print_r($router -> getRoutes());
echo '</pre>';

$router -> dispatch();