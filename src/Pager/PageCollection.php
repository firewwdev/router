<?php

namespace Firewwdev\Router\Pager;

class PageCollection
{

    private array $pages = [];

    // -> Adiciona uma página no array $this -> pages
    public function registerPage(Page $page): void
    {
        $this -> pages[] = $page;
    }

    public function getPages()
    {
        return $this -> pages;
    }

}