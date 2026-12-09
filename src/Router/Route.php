<?php

namespace Firewwdev\Router\Router;

use Firewwdev\Router\Enums\HttpMethod;
use Firewwdev\Router\Helper\UriHelper;

class Route
{

    private HttpMethod $method;
    private string $uri;
    private mixed $handler; 
    private bool $hasParameters = false;

    public function __construct(
        HttpMethod $method, 
        string $uri, 
        callable $handler // -> Pode ser Callable Array ex: [Usuario::class, 'index'] 
        // -> Precisa ser um objeto ou uma classe válida que contenha um método definido como uma string no segundo parâmetro
    )
    {
        $this -> method = $method;
        $this -> uri = $uri;
        $this -> handler = $handler;
        $this -> hasParameters = $this -> checkParameters(UriHelper::formatUri($uri));
    }

    // -> Valida se o array da URI contém algum valor que seja parâmetro, ex: {id}, {valor}...
    private function checkParameters(array $uri): bool
    {

        foreach($uri as $path_segment){

            // Retorna true se o valor atual começa com '{' e termina com '}'
            if(str_starts_with($path_segment, '{') && str_ends_with($path_segment, '}')){
                return true;
            }

        }

        return false;

    }

    // -> Retorna o método do objeto Route
    public function getMethod(): HttpMethod
    {
        return $this -> method;
    }

    // -> Retorna a Uri do objeto Route
    public function getUri(): string
    {
        return $this -> uri;
    }

    // -> Retorna a Uri formatada como lista do objeto Route
    public function getFormatedUri(): array
    {
        return UriHelper::formatUri($this -> uri);
    }

    // -> Retorna o Handler indentificado como um callable - método/closure(função anônima)/funções
    public function getHandler(): callable
    {
        return $this -> handler;
    }

    // -> Retorna um valor booleano se a rota contém parâmetros
    public function getHasParameters(): bool
    {
        return $this -> hasParameters;
    }

    public function returnSelf()
    {
        return $this;
    }

}