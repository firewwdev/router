<?php

declare(strict_types=1);

namespace Firewwdev\Router;

// Dependências
use Firewwdev\Router\Enums\HttpMethod;
use Firewwdev\Router\Router\Route;
use Firewwdev\Router\Router\RouteCollection;
use Firewwdev\Router\Dispatcher; 

class Router
{

    private static ?RouteCollection $routeCollection = null;
    private static ?Dispatcher $dispatcher = null;

    public function __construct(
    )
    {
        self::$routeCollection ??= new RouteCollection();
        self::$dispatcher ??= new Dispatcher(self::$routeCollection);
    }

    // -> Registra rota do método http GET
    public static function get(string $uri, callable $handler): void
    {

        $route = new Route(HttpMethod::GET, $uri, $handler);

        // -> Registra a rota em $routes[] do $this -> RouteCollection
        self::getRouteCollection() -> registerRoute($route);

    }

    //-> Registra rota do método http POST
    public static function post(string $uri, callable $handler): void
    {

        $route = new Route(HttpMethod::POST, $uri, $handler);

        // -> Registra a rota em $routes[] do $this -> RouteCollection
        self::getRouteCollection() -> registerRoute($route);

    }

    // -> Registra rota do método http PUT
    public static function put(string $uri, callable $handler): void
    {

        $route = new Route(HttpMethod::PUT, $uri, $handler);

        // -> Registra a rota em $routes[] do $this -> RouteCollection
        self::getRouteCollection() -> registerRoute($route);

    }

    // -> Registra rota do método http PATCH
    public static function patch(string $uri, callable $handler): void
    {

        $route = new Route(HttpMethod::PATCH, $uri, $handler);

        // -> Registra a rota em $routes[] do $this -> RouteCollection
        self::getRouteCollection() -> registerRoute($route);

    }

    // -> Registra rota do método http DELETE
    public static function delete(string $uri, callable $handler): void
    {

        $route = new Route(HttpMethod::DELETE, $uri, $handler);

        // -> Registra a rota em $routes[] do $this -> RouteCollection
        self::getRouteCollection() -> registerRoute($route);

    }

    // Valida e executa a rota se ela existir
    public static function dispatch(): void
    {
        self::$dispatcher -> dispatch();
    }

    // -> Retorna a instância do RouteCollection
    public static function getRouteCollection()
    {
        return self::$routeCollection;
    }

}