<?php

namespace Firewwdev\Router\Router;

use Firewwdev\Router\Helper\UriHelper;

class RouteMatcher
{

    public function matcher(array $routes): ?array
    {

        $request_uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH); // Armazena a URI

        $request_uri = explode('/', trim($request_uri, '/')); // Formata a URI em um array

        foreach($routes as $routes_key => $routes_value){
            
            $route = $routes_value -> getFormatedUri($routes_value);

            $parameters = []; // -> Armazena os parâmetros da uri atual caso contenha

            // Valida cada vez que o path_segment da Uri bate com o da rota
            $valido = 0;

            foreach($route as $route_key => $route_value){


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

}