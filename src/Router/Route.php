<?php

namespace Firewwdev\Router\Router;

use Firewwdev\Router\Enums\HttpMethod;
use Firewwdev\Router\Helper\UriHelper;

// Exceptions
use Firewwdev\Router\Exceptions\DuplicateParameterException;
use Firewwdev\Router\Exceptions\InvalidRouteParameterException;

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
        $this -> uri = $this -> validateRoute($uri);
        $this -> handler = $handler;
        $this -> hasParameters = $this -> checkParameters(UriHelper::formatUri($uri));
    }

    // -> Valida se o array da URI contém algum valor que seja parâmetro, ex: {id}, {valor}...
    private function checkParameters(array $uri): bool
    {

        foreach($uri as $path_segment){

            // Retorna true se o valor atual começa com '{' e termina com '}'
            if(UriHelper::isParameter($path_segment)){
                return true;
            }

        }

        return false;

    }

    // -> Validação da rota
    private function validateRoute(string $uri): string
    {

        $formated_uri = UriHelper::formatUri($uri);

        if(!$this -> validateParameters($formated_uri)){
            throw new InvalidRouteParameterException();
        }

        if(!$this -> validateDuplicateParameters($formated_uri)){
            throw new DuplicateParameterException();
        }

        return $uri;

    }

    // -> Validação de parâmetro duplicado
    private function validateDuplicateParameters(array $formated_uri): bool
    {

        // -> Atribui somente os parâmetros para a lista $parameters
        $parameters = array_filter($formated_uri, fn($segment) => UriHelper::isParameter($segment));

        // -> Valida se existem parâmetros duplicados
        if(count($parameters) !== count(array_unique($parameters))){
            return false;
        }

        return true;
    }

    // -> Validação de parâmetro inválido
    private function validateParameters(array $formated_uri): bool
    {
        // -> Atribui somente os parâmetros para a lista $parameters
        //$parameters = array_filter($formated_uri, fn($segment) => UriHelper::isParameter($segment));

        foreach($formated_uri as $segment){

            if(
                !str_contains($segment, '{') &&
                !str_contains($segment, '}')
            ){
                continue;
            }

            // -> Valida o parâmetro com expressão regular
            if(!preg_match('/^\{[a-zA-Z_][a-zA-Z0-9_]*\}$/', $segment)){
                return false;
            }

        }

        return true;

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