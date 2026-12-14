<?php

namespace Firewwdev\Router\Exceptions;

use Exception;

class InvalidRouteParameterException extends Exception
{
    public function __construct()
    {
        return parent::__construct('Sua rota contém um parâmetro inválido.');
    }
}