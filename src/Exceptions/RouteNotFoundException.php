<?php

namespace Firewwdev\Router\Exceptions;

use Exception;

class RouteNotFoundException extends Exception
{
    public function __construct()
    {
        return parent::__construct('Nenhuma rota foi encontrada.');
    }
}