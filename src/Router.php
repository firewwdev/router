<?php

namespace Firewwdev\Router;

use Firewwdev\Router\Route;
use Firewwdev\Router\RouteCollection;
use Firewwdev\Router\RouteMatcher;
use Firewwdev\Router\HttpMethod;

class Router
{

    public function __construct(
        private RouteCollection $routeCollection = new RouteCollection,
        private RouteMatcher $routeMatcher = new RouteMatcher
    )
    {}

    // -> Registra rota do método http GET
    public function get(string $uri, callable $handler): void
    {

        $route = new Route(HttpMethod::GET, $uri, $handler);

        // -> Registra a rota em $routes[] do $this -> RouteCollection
        $this -> routeCollection -> registerRoute($route);

    }

    // -> Função que executa a ação definida na rota em $routeCollection (VALIDAÇÃO É BOM FAZER SEPARADO - SOMENTE EXECUCAO)
    public function dispatch()
    {
        $routes = $this -> routeCollection -> getRoutes(); // -> Recebe as rotas registradas

        // -> Retorna uma rota, se não for encontrada retorna null
        $route = $this -> routeMatcher -> matcher($routes);

        if($route === null){
            return;
        }

        $response = $route -> getHandler()();

        echo $response;

    }

    // -> Função temporaria para retornar as rotas registradas e nao deixar o $this -> RouteCollection publico
    public function getRoutes(): array
    {
        return $this -> routeCollection -> getRoutes();
    }

}