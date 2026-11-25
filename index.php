<?php

require_once __DIR__ . '/vendor/autoload.php';

use Firewwdev\Router\Router;

$router = new Router();

$router -> get('/home', fn() => 'Hello world!');

echo '<pre>';
print_r($router -> getRoutes());
echo '</pre>';
