<?php

namespace Firewwdev\Router;

use Firewwdev\Router\Route;

class RouteCollection
{

    public array $routes = [];

    // -> Adiciona a rota no array de rotas '$this -> routes[]'
    public function registerRoute(Route $route): void
    {
        $this -> routes[] = $route;
    }

}