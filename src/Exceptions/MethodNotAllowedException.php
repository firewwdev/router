<?php

namespace Firewwdev\Router\Exceptions;

use Exception;
use Throwable;
use Override;

class MethodNotAllowedException extends Exception
{
    public function __construct()
    {
        return parent::__construct('Método HTTP não permitido.');
    }
}