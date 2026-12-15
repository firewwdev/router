<?php

namespace Firewwdev\Router;


// Dependências
use Firewwdev\Router\Pager\Page;
use Firewwdev\Router\Pager\PageCollection;

class Pager
{

    private static ?PageCollection $pageCollection = null;

    public static function page(string $uri, string $page_path)
    {

        // -> Cria um novo objeto do tipo Page
        $page = new Page($uri, $page_path);

        // -> Adiciona a página no array de páginas do pageCollection
        self::getPageCollection() -> registerPage($page);

    }

    // -> Retorna a instância do PageCollection
    public static function getPageCollection(): PageCollection
    {
        return self::$pageCollection ??= new PageCollection();
    }



}