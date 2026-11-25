<?php

namespace Firewwdev\Router;

use Firewwdev\Router\Route;
use Firewwdev\Router\RouteCollection;
use Firewwdev\Router\HttpMethod;

class Router
{

    public function __construct(
        private RouteCollection $routeCollection = new RouteCollection
    )
    {}

    // -> Registra rota do método http GET
    public function get(string $uri, callable $handler)
    {

        $route = new Route(HttpMethod::GET, $uri, $handler);

        $this -> routeCollection -> registerRoute($route);

    }

    // -> Função que executa a ação definida na rota em $routeCollection (VALIDAÇÃO É BOM FAZER SEPARADO - SOMENTE EXECUCAO)
    public function dispatch()
    {
        $routes = $this -> routeCollection -> getRoutes(); // -> Recebe as rotas registradas
    }

    // -> Função temporaria para retornar as rotas registradas e nao deixar o $this -> routeCollection publico
    public function getRoutes(){
        return $this -> routeCollection -> getRoutes();
    }

}