<?php

namespace Firewwdev\Router\Pager;

use Firewwdev\Router\Helper\UriHelper;
use Firewwdev\Router\Enums\HttpMethod;

use Firewwdev\Router\Exceptions\FileNotFoundException;
use Firewwdev\Router\Exceptions\InvalidFileExtensionException;

class Page
{

    private string $uri;
    private string $page_path;
    private HttpMethod $method;

    public function __construct(string $uri, string $page_path, HttpMethod $method = HttpMethod::GET)
    {
        $this -> uri = $uri;
        $this -> page_path = $page_path;
        $this -> method = $method;
    }

    // -> Renderiza a página html
    public function getHtml(): string
    {

        // -> Recebe o caminho do arquivo da página 
        $path = $this -> page_path;

        // -> Valida se existe um arquivo nesse caminho
        if(!is_file($path)){
            throw new FileNotFoundException();
        } 

        // -> Retorna a extensão do arquivo
        $extension = pathinfo($path, PATHINFO_EXTENSION);

        // -> Valida se o arquivo possui extensão .php ou .html
        if(!in_array($extension, ['php', 'html'], true)){
            throw new InvalidFileExtensionException();
        }

        $level = ob_get_level();

        // -> Inicia o buffer 
        ob_start();

        try{

            // -> Inclui o arquivo no buffer
            include $path; 

            // -> Retorna o conteúdo da página e apaga a o buffer
            return (string) ob_get_clean();

        }finally{

            // -> Limpa os buffer criados depois do nível inicial $level
            while(ob_get_level() > $level){
               ob_end_clean(); 
            }

        }

    }

    // -> Retorna a URI da página
    public function getUri(): string
    {
        return $this -> uri;
    }

    // -> Retorna a Uri formatada como lista do objeto Route
    public function getFormatedUri(): array
    {
        return UriHelper::formatUri($this -> uri);
    }

    // -> Retorna o método do objeto Page
    public function getMethod(): HttpMethod
    {
        return $this -> method;
    }

}