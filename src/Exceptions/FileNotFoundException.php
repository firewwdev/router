<?php

namespace Firewwdev\Router\Exceptions;

use Exception;

class FileNotFoundException extends Exception
{ 
    public function __construct()
    {
        return parent::__construct('Arquivo não encontrado.');
    }
}