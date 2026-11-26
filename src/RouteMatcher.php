<?php

namespace Firewwdev\Router;

use Firewwdev\Router\Route;

class RouteMatcher
{

    public function matcher(array $routes)
    {

        $request_uri = $_SERVER['REQUEST_URI'];
        $request_uri = explode('/', trim($request_uri, '/')); 
        var_dump($request_uri);
        echo '</br>';
        echo '</br>';
        foreach($routes as $routes_key => $routes_value){
            
            $route = $routes_value -> getFormatedUri();

            foreach($route as $route_key => $route_value){

                // -> Valida se a $request_uri é igual a $uri definida na rota
                // true = retorna a própria rota
                // false = retorna null
                $request_uri_value = $request_uri[$route_key];
                echo $request_uri_value;
                echo $route_value;
                if($request_uri_value === $route_value){

                }

                //if($request_uri_value === $route)

            }



        }

        // echo ' nao passou';
        // return null;

    }
}