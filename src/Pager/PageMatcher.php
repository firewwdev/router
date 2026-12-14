<?php

namespace Firewwdev\Router\Pager;

class PageMatcher
{

    public function matcher(array $pages): ?array
    {

        $request_uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH); // Armazena a URI

        $request_uri = explode('/', trim($request_uri, '/')); // Formata a URI em um array

        foreach($pages as $pages_key => $pages_value){
            
            $page = $pages_value -> getFormatedUri();

            // Valida cada vez que o path_segment da Uri bate com o da rota
            $valido = 0;

            foreach($page as $page_key => $page_value){


                // -> Valida se o método da requisição bate com o método registrado na rota
                if($_SERVER['REQUEST_METHOD'] !== $pages_value -> getMethod()){
                    $valido = 0;
                    continue;
                } 

                // -> Valida se a $request_uri é igual a $uri definida na rota
                // true = retorna a própria rota
                // false = retorna null
                if(count($request_uri) !== count($page)){
                    $valido = 0;
                    continue;
                }
                
                $request_uri_value = $request_uri[$page_key];

                // Valida se a rota definida é igual à uri
                if(
                    $request_uri_value === $page_value
                ){
                    $valido++;
                    
                }

                // -> Valida se todas as validações iguais tem o mesmo valor de segmentos da rota
                if($valido === count($page)){

                    // -> Retorna o objeto da rota
                    return [
                        'page' => $pages_value,
                    ]; 

                }
                
                continue;

            }

        }

        return null; // -> Retorna null caso nenhuma rota seja válida.

    }

}