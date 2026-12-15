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

    // -> Retorna os métodos disponíveis da rota
    public function getAllowedMethods()
    {
        $this -> allow_methods;
    }

}