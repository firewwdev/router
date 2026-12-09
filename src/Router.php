<?php

declare(strict_types=1);

namespace Firewwdev\Router;

// Dependências
use Firewwdev\Router\Enums\HttpMethod;
use Firewwdev\Router\Http\Response;
use Firewwdev\Router\Router\Route;
use Firewwdev\Router\Router\RouteCollection;
use Firewwdev\Router\Router\RouteMatcher;

// Exceptions
use Firewwdev\Router\Exceptions\RouteNotFoundException;
use Firewwdev\Router\Exceptions\InvalidResponseTypeException;

class Router
{

    private RouteCollection $routeCollection;
    private RouteMatcher $routeMatcher;

    public function __construct(
    )
    {
        $this -> routeCollection = new routeCollection();
        $this -> routeMatcher = new routeMatcher();
    }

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

    public function dispatch(): void
    {
        $routes = $this -> routeCollection -> getRoutes();

        $route_founded = $this -> routeMatcher -> matcher($routes) ?? null;

        if($route_founded === null){
            throw new RouteNotFoundException;
        }

        $route = $route_founded['route'];
        $parameters = $route_founded['parameters'];

        $response = $route -> getHandler()(...$parameters);

        if(!$response instanceof Response){
            throw new InvalidResponseTypeException;
        }

        $response -> send();
    }

    // -> Função temporaria para retornar as rotas registradas e nao deixar o $this -> RouteCollection publico
    public function getRoutes(): array
    {
        return $this -> routeCollection -> getRoutes();
    }

}