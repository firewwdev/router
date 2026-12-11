<?php

namespace Firewwdev\Router;

use Firewwdev\Router\Dispatcher;
use Firewwdev\Router\Pager;
use Firewwdev\Router\Router;

class Application
{

    public static function init(): void
    {
        new Router();
        new Pager();
        new Dispatcher();
    }

}