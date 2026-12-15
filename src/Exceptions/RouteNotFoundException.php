<?php

namespace Firewwdev\Router\Exceptions;

use Exception;

// Código HTTP sugerido pela aplicação: 404 Not Found
class RouteNotFoundException extends Exception
{
    public function __construct()
    {
        return parent::__construct('Nenhuma rota foi encontrada.');
    }
}