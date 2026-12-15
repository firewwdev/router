<?php

namespace Firewwdev\Router\Exceptions;

use Exception;

// Código HTTP sugerido pela aplicação: 405 Method Not Allowed
class MethodNotAllowedException extends Exception
{


    public function __construct(
        private array $allow_methods
    )
    {
        return parent::__construct('Método HTTP não permitido.');
    }

    // -> Retorna uma lista dos métodos disponíveis da rota
    public function getAllowedMethods(): array
    {
        return $this -> allow_methods;
    }

}