<?php

namespace Firewwdev\Router\Pager;

class Page
{

    private string $uri;
    private string $page_content;

    public function __construct(string $uri, string $page_content)
    {
        $this -> uri = $uri;
        $this -> page_content = $page_content;
    }

    public function getUri()
    {
        return $this -> uri;
    }

    public function getPageContent()
    {
        return $this -> page_content;
    }

}