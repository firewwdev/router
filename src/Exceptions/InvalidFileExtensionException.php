<?php

namespace Firewwdev\Router\Exceptions;

use Exception;
class InvalidFileExtensionException extends Exception
{

    public function __construct()
    {
        return parent::__construct("Extensões aceitas: { php, html }");
    }
}