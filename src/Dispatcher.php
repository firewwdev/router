<?php

namespace Firewwdev\Router;

// Dependências
use Firewwdev\Router\Router;
use Firewwdev\Router\Pager;
use Firewwdev\Router\Router\RouteMatcher;
use Firewwdev\Router\Pager\PageMatcher;
use Firewwdev\Router\Http\Response;

// Exceptions
use Firewwdev\Router\Exceptions\RouteNotFoundException;
use Firewwdev\Router\Exceptions\InvalidResponseTypeException;
use Firewwdev\Router\Exceptions\RouteCollisionException;

class Dispatcher
{

    private RouteMatcher $routeMatcher;
    private PageMatcher $pageMatcher;

    public function __construct()
    {
        $this -> routeMatcher = new RouteMatcher();
        $this -> pageMatcher = new PageMatcher();
    }

    private function matcher(): Response
    {

        $routes = Router::getRouteCollection() -> getRoutes();
        
        // -> Organiza a lista de rotas deixando as estáticas sendo as primeiras
        usort($routes, function ($a, $b){
            return $a -> getHasParameters() <=> $b -> getHasParameters();
        });

        $pages = Pager::getPageCollection() -> getPages();

        $route_founded = $this -> routeMatcher -> matcher($routes) ?? null;
        $page_founded = $this -> pageMatcher -> matcher($pages) ?? null;

        // -> Retorna exception caso nenhuma rota for encontrada
        if($route_founded === null && $page_founded === null){
            throw new RouteNotFoundException;
        }

        // -> Atribui valor da rota e da página
        $route = $route_founded['route'] ?? null;
        $page = $page_founded['page'] ?? null;

        // -> Valida se tem uma page e uma route com a mesma URI e o mesmo método
        if(
            ($route !== null && $page !== null) && 
            ($route -> getMethod() === $page -> getMethod()) &&
            ($route -> getUri() === $page -> getUri())
        ){
            throw new RouteCollisionException();
        }

        $response = null;

        if($route !== null){
            // -> Recebe o parâmeto da rota caso ela seja válida
            $parameters = $route_founded['parameters'] ?? null;

            // -> Route Handler
            $response = $route -> getHandler()(...$parameters);

        }

        if($page !== null){

            // -> Page HTML
            $response = Response::html($page -> getHtml());

        }

        // -> Valida se $response é um objeto Response
        if(!$response instanceof Response){
            throw new InvalidResponseTypeException;
        }

        return $response;

    }

    // -> Roda a aplicação
    public static function dispatch(): void
    {
        $response = (new self()) -> matcher();

        $response -> send();

    }

}