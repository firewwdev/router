<?php

namespace Firewwdev\Router;

use Firewwdev\Router\Pager\Page;
use Firewwdev\Router\Pager\PageCollection;

class Pager
{

    private static ?PageCollection $pageCollection = null;

    public function __construct()
    {
        self::$pageCollection ??= new PageCollection();
    }

    public static function page(string $uri, string $page_content)
    {

        // -> Cria um novo objeto do tipo Page
        $page = new Page($uri, $page_content);

        // -> Adiciona a página no array de páginas do pageCollection
        self::getPageCollection() -> registerPage($page);

    }

    

    // -> Retorna a instância do PageCollection
    private static function getPageCollection()
    {
        return self::$pageCollection;
    }



}