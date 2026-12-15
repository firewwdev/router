<?php

namespace Firewwdev\Router\Exceptions;

use Exception;

// Código HTTP sugerido pela aplicação: 500 Internal Server Error
class RouteCollisionException extends Exception
{
    public function __construct()
    {
        return parent::__construct("Duas ou mais rotas com as mesma URI foram indêntificadas.");
    }
}