<?php

namespace Firewwdev\Router\Exceptions;

use Exception;

// -> Lançada quando a rota tem 2 ou mais parâmetros idênticos
class DuplicateParameterException extends Exception
{
    public function __construct()
    {
        return parent::__construct('Sua rota contém parâmetros duplicados.');
    }
}