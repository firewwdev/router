<?php

namespace Firewwdev\Router;

use Firewwdev\Router\Pager\Page;
use Firewwdev\Router\Pager\PageCollection;

class Pager
{

    private PageCollection $pageCollection;

    public function __construct()
    {
        $this -> pageCollection = new PageCollection();
    }

    public function page(string $uri, string $page_content)
    {

        // -> Cria um novo objeto do tipo Page
        $page = new Page($uri, $page_content);

        // -> Adiciona a página no array de páginas do pageCollection
        $this -> pageCollection -> registerPage($page);

    }

}