<?php

declare(strict_types=1);

namespace Firewwdev\Router;

// Dependências
use Firewwdev\Router\Response;
use Firewwdev\Router\Route;
use Firewwdev\Router\RouteCollection;
use Firewwdev\Router\RouteMatcher;
use Firewwdev\Router\HttpMethod;

// Exceptions
use Firewwdev\Router\Exceptions\RouteNotFoundException;
use firewwdev\Router\Exceptions\InvalidResponseTypeException;

class Router
{

    public function __construct(
        private RouteCollection $routeCollection,
        private RouteMatcher $routeMatcher
    )
    {}

    // -> Registra rota do método http GET
    public function get(string $uri, callable $handler): void
    {

        $route = new Route(HttpMethod::GET, $uri, $handler);

        // -> Registra a rota em $routes[] do $this -> RouteCollection
        $this -> routeCollection -> registerRoute($route);

    }

    // -> Registra rota do método http GET
    public function post(string $uri, callable $handler): void
    {

        $route = new Route(HttpMethod::POST, $uri, $handler);

        // -> Registra a rota em $routes[] do $this -> RouteCollection
        $this -> routeCollection -> registerRoute($route);

    }

    // -> Registra rota do método http GET
    public function put(string $uri, callable $handler): void
    {

        $route = new Route(HttpMethod::PUT, $uri, $handler);

        // -> Registra a rota em $routes[] do $this -> RouteCollection
        $this -> routeCollection -> registerRoute($route);

    }

    // -> Registra rota do método http GET
    public function patch(string $uri, callable $handler): void
    {

        $route = new Route(HttpMethod::PATCH, $uri, $handler);

        // -> Registra a rota em $routes[] do $this -> RouteCollection
        $this -> routeCollection -> registerRoute($route);

    }

    // -> Registra rota do método http GET
    public function delete(string $uri, callable $handler): void
    {

        $route = new Route(HttpMethod::DELETE, $uri, $handler);

        // -> Registra a rota em $routes[] do $this -> RouteCollection
        $this -> routeCollection -> registerRoute($route);

    }

    // -> Função que executa a ação definida na rota em $routeCollection
    public function dispatch(): void
    {
        $routes = $this -> routeCollection -> getRoutes(); // -> Recebe as rotas registradas

        // -> Retorna uma rota, se não for encontrada retorna null
        $route_founded = $this -> routeMatcher -> matcher($routes) ?? null;

        // -> Verifica se alguma rota foi encontrada
        if($route_founded === null){
            throw new RouteNotFoundException;
        }

        // -> Recebe um array com os parâmetros existentes
        $route = $route_founded['route'];
        $parameters = $route_founded['parameters'];

        // -> Passa os parâmetros usando Spread Operador - desenpacota o array dentro da função
        $response = $route -> getHandler()(...$parameters);

        // -> Valida se a resposta é um objeto Response
        if(!$response instanceof Response){
            throw new InvalidResponseTypeException;
        }

        // -> Envia a resposta para o cliente
        $response -> send();

    }

    // -> Função temporaria para retornar as rotas registradas e nao deixar o $this -> RouteCollection publico
    public function getRoutes(): array
    {
        return $this -> routeCollection -> getRoutes();
    }

}