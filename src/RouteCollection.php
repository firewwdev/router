<?php

namespace Firewwdev\Router;

use Firewwdev\Router\Route;

class RouteCollection
{

    private array $routes = [];

    // -> Adiciona a rota no array de rotas '$this -> routes[]'
    public function registerRoute(Route $route): void
    {
        $this -> routes[] = $route;
    }

    // -> Retorna a lista de objetos do tipo Route
    public function getRoutes()
    {
        return $this -> routes;
    }

}