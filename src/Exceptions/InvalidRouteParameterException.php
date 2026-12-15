<?php

namespace Firewwdev\Router\Exceptions;

use Exception;

// Código HTTP sugerido pela aplicação: 500 Internal Server Error
class InvalidRouteParameterException extends Exception
{
    public function __construct()
    {
        return parent::__construct('Sua rota contém um parâmetro inválido.');
    }
}