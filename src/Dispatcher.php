<?php

namespace Firewwdev\Router;

// Dependências
use Firewwdev\Router\Router;
use Firewwdev\Router\Router\RouteCollection;
use Firewwdev\Router\Router\RouteMatcher;
use Firewwdev\Router\Http\Response;

// Exceptions
use Firewwdev\Router\Exceptions\RouteNotFoundException;
use Firewwdev\Router\Exceptions\InvalidResponseTypeException;

class Dispatcher
{

    private RouteMatcher $routeMatcher;

    public function __construct(
        private RouteCollection $routeCollection
    )
    {
        $this->routeMatcher = new RouteMatcher();
    }

    public function dispatch(): void
    {

        $routes = $this->routeCollection->getRoutes();

        $route_founded = $this->routeMatcher->matcher($routes) ?? null;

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

}