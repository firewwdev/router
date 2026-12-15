<?php

namespace Firewwdev\Router\Router;

use Firewwdev\Router\Helper\UriHelper;

use Firewwdev\Router\Exceptions\MethodNotAllowedException;

class RouteMatcher
{

    public function matcher(array $routes): ?array
    {

        $request_uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH); // Armazena a URI

        $request_uri = explode('/', trim($request_uri, '/')); // Formata a URI em um array

        $uri_match = false;

        $route_matched = [];

        foreach($routes as $routes_key => $routes_value){
            
            $route = $routes_value -> getFormatedUri($routes_value);

            $parameters = []; // -> Armazena os parâmetros da uri atual caso contenha

            // -> Valida cada vez que o path_segment da Uri bate com o da rota
            $valido = 0;

            if(count($request_uri) !== count($route)){
                continue;
            }

            // -> Validação dos segmentos da rota com uri
            foreach($route as $route_key => $route_value){
                
                $request_uri_value = $request_uri[$route_key];

                // -> Verifica se os parâmetros são iguais e pula caso o valor atual da rota definida seja um parâmetro, ex: {id}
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

            }

            if($valido === count($route)){
                $uri_match = true;
            }else{
                continue;
            }

            // -> Valida se o método da requisição bate com o método registrado na rota
            if($_SERVER['REQUEST_METHOD'] !== $routes_value -> getMethod() -> value){
                $route_matched[] = $routes_value -> getMethod() -> value;
                continue;
            }

            // -> Retorna o objeto da rota e os parâmetros
            return [
                'route' => $routes_value,
                'parameters' => $parameters
            ];  
            
        }

        var_dump($route_matched);

        // -> Valida se a rota existe mas está com um método não permitido (Erro 405)
        if($uri_match){
            throw new MethodNotAllowedException($route_matched);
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