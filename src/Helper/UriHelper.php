<?php

namespace Firewwdev\Router\Helper;

class UriHelper
{

    // -> Formata a URI inserida como parâmetro
    // Ex: localhost:8000/usuario/teste vira um array com {usuario, teste}
    static public function formatUri(string $uri): array
    {

        // trim() -> Remove o '/' do início e fim da string
        // explode() -> Transforma a string em array de acordo com um símbolo separador '/'
        return explode('/', trim($uri, '/')); 

    }

    static public function isParameter(string $value): bool
    {
        if(str_starts_with($value, '{') && str_ends_with($value, '}')){
            return true;
        }
        return false;
    }

}