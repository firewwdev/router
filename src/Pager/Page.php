<?php

namespace Firewwdev\Router\Pager;

use Firewwdev\Router\Helper\UriHelper;

class Page
{

    private string $uri;
    private string $page_path;

    public function __construct(string $uri, string $page_path)
    {
        $this -> uri = $uri;
        $this -> page_path = $page_path;
    }

    // -> Renderiza a página html
    public function getHtml(): string
    {
        ob_start();

        include $this -> page_path;

        return ob_get_clean();
    }

    // -> Retorna a URI da página
    public function getUri(): string
    {
        return $this -> uri;
    }

    // -> Retorna a Uri formatada como lista do objeto Route
    public function getFormatedUri(): array
    {
        return UriHelper::formatUri($this -> uri);
    }

}