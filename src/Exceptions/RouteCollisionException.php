<?php

namespace Firewwdev\Router\Exceptions;

use Exception;

class RouteCollisionException extends Exception
{
    public function __construct()
    {
        return parent::__construct("Duas ou mais rotas com as mesma URI foram indêntificadas.");
    }
}