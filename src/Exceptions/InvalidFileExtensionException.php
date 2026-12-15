<?php

namespace Firewwdev\Router\Exceptions;

use Exception;

// Código HTTP sugerido pela aplicação: 500 Internal Server Error
class InvalidFileExtensionException extends Exception
{

    public function __construct()
    {
        return parent::__construct("Extensões aceitas: { php, html }");
    }
}