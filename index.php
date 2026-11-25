<?php

require_once __DIR__ . '/vendor/autoload.php';

use Firewwdev\Router\Router;
use Firewwdev\Router\RouteCollection;

$router = new Router();

$router -> get('/home', fn() => 'Hello world!');

echo '<pre>';
print_r($router -> routeCollection -> routes);
echo '</pre>';
