<?php

namespace Firewwdev\Router\Exceptions;

use Exception;

class InvalidResponseTypeException extends Exception
{

    public function __construct()
    {
        return parent::__construct('Sua resposta tem um tipo inválido.');
    }

}