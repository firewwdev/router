<?php

namespace Firewwdev\Router;

use Firewwdev\Router\Route;

class RouteMatcher
{

    public function matcher(array $routes): ?array
    {

        $request_uri = $_SERVER['REQUEST_URI']; // Armazena a URI

        $query_string = $_SERVER['QUERY_STRING'] ?? null; // Armazena a query string da URI caso contenha

        $request_uri = strstr($request_uri, '?', true); // Formata a URI tirando query string

        $request_uri = explode('/', trim($request_uri, '/')); // Formata a uri em um array
        
        //var_dump($request_uri);

        foreach($routes as $routes_key => $routes_value){
            
            $route = $routes_value -> getFormatedUri();

            // Valida cada vez que o path_segment da Uri bate com o da rota
            $valido = 0;

            foreach($route as $route_key => $route_value){

                $parameters = []; // -> Armazena os parâmetros da uri atual caso contenha

                // -> Valida se o método da requisição bate com o método registrado na rota
                if($_SERVER['REQUEST_METHOD'] !== $routes_value -> getMethod() -> value){
                    $valido = 0;
                    continue;
                } 
 
                // -> Valida se a $request_uri é igual a $uri definida na rota
                // true = retorna a própria rota
                // false = retorna null
                if(count($request_uri) !== count($route)){
                    $valido = 0;
                    continue;
                }
                
                $request_uri_value = $request_uri[$route_key];

                // Verifica se os parâmetros são iguais e pula caso o valor atual da rota definida seja um parâmetro, ex: {id}
                if(
                    $request_uri_value === $route_value ||
                    (str_starts_with($route_value, '{') && 
                    str_ends_with($route_value, '}'))
                ){
                    $valido++;

                    if($this -> isParameter($route_value)){
                        $parameters[trim($route_value, '{}',)] = $request_uri_value;
                    }
                    
                }

                // -> Valida se todas as validações iguais tem o mesmo valor de segmentos da rota
                if($valido === count($route)){

                    // -> Retorna o objeto da rota e os parâmetros
                    return [
                        'route' => $routes_value,
                        'parameters' => $parameters
                    ]; 

                }
                
                continue;

            }

        }

        return null; // -> Retorna null caso nenhuma rota seja válida.

    }

    private function isParameter(string | int $path_segment): bool
    {
        if(str_starts_with($path_segment, '{') && str_ends_with($path_segment, '}')){
            return true;
        }
        
        return false;
    }

    private function isQueryString(){

    }

}