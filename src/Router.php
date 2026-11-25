<?php

namespace Firewwdev\Router;

use Firewwdev\Router\Route;
use Firewwdev\Router\RouteCollection;
use Firewwdev\Router\HttpMethod;

class Router
{

    public function __construct(
        public RouteCollection $routeCollection = new RouteCollection
    )
    {}

    // -> Registra rota do método http GET
    public function get(string $uri, callable $handler)
    {

        $route = new Route(HttpMethod::GET, $uri, $handler);

        $this -> routeCollection -> registerRoute($route);

    }

}