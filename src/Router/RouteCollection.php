<?php

namespace Firewwdev\Router\Router;

use Firewwdev\Router\Exceptions\RouteCollisionException;

class RouteCollection
{

    private array $routes = [];

    // -> Adiciona a rota no array de rotas '$this -> routes[]'
    public function registerRoute(Route $route): void
    {

        // -> Valida se a rota a ser criada é idêntica a outra
        foreach($this -> routes as $an_route){
            if(
                $an_route -> getUri() === $route -> getUri() &&
                $an_route -> getMethod() === $route -> getMethod()
            ){
                throw new RouteCollisionException();
            }
        }

        $this -> routes[] = $route;

    }

    // -> Retorna a lista de objetos do tipo Route
    public function getRoutes()
    {
        return $this -> routes;
    }

}