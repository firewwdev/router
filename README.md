# Router PHP

Router HTTP simples em PHP para registrar rotas, comparar método e URI e executar callbacks. Os handlers respondem usando `Response`, que permite enviar conteúdo HTML ou JSON com status HTTP e cabeçalhos.

## Recursos

- Rotas estáticas e dinâmicas, com parâmetros como `/usuarios/{id}`.
- Métodos HTTP: GET, POST, PUT, PATCH e DELETE.
- Respostas HTML e JSON por meio de `Response::html()` e `Response::json()`.
- Configuração do status HTTP nas respostas (200 por padrão).
- Validação de que cada handler retorna um objeto `Response`.

Quando nenhuma rota corresponde à requisição, `dispatch()` lança `RouteNotFoundException`. A aplicação deve capturar essa exceção e enviar a resposta apropriada; o router não envia automaticamente o status 404 nesse caso.

## Requisitos

- PHP 8.1 ou superior, abaixo da versão 9.
- Composer.

> Para executar os testes de desenvolvimento com PHPUnit 13, use PHP 8.4.1 ou superior.

## Instalação

### Clonando o repositório

```bash
git clone https://github.com/firewwdev/router.git
cd router
composer install --no-dev
```

`--no-dev` instala apenas as dependências necessárias para usar o router. Para contribuir e executar os testes, use PHP 8.4.1 ou superior e rode:

```bash
composer install
vendor/bin/phpunit
```

### Instalando pelo Composer

```bash
composer require fireww.dev/router
```

## Uso básico

Cada handler deve retornar um objeto `Response`. `dispatch()` envia o status, os cabeçalhos e o corpo dessa resposta.

```php
<?php

require __DIR__ . '/vendor/autoload.php';

use Firewwdev\Router\Response;
use Firewwdev\Router\RouteCollection;
use Firewwdev\Router\RouteMatcher;
use Firewwdev\Router\Router;

$router = new Router(
    new RouteCollection(),
    new RouteMatcher()
);

$router->get(
    '/usuarios/{nome}',
    static fn (string $nome): Response => Response::html(
        '<h1>Olá, ' . htmlspecialchars($nome, ENT_QUOTES, 'UTF-8') . '!</h1>'
    )
);

$router->get(
    '/api/status',
    static fn (): Response => Response::json(['status' => 'ok'])
);

$router->get(
    '/api/nao-encontrado',
    static fn (): Response => Response::json(['error' => 'Não encontrado'], 404)
);

$router->dispatch();
```

`Response::html($html, $statusCode = 200)` define o cabeçalho `Content-Type: text/html; charset=UTF-8`. `Response::json($data, $statusCode = 200)` define `Content-Type: application/json`. Ambos aceitam um status HTTP opcional.

Se um handler retornar algo diferente de `Response`, o router lança `InvalidResponseTypeException`.

## Executando o exemplo

Instale as dependências e inicie o servidor PHP embutido na raiz do projeto:

```bash
php -S 127.0.0.1:8000 index.php
```

Rotas disponíveis no exemplo:

| Método | URL | Resposta |
|---|---|---|
| GET | `http://127.0.0.1:8000/get` | JSON `{"message":"ta maluco"}`, status 200 |
| GET | `http://127.0.0.1:8000/nome/Gabriel` | HTML com a saudação |
| POST | `http://127.0.0.1:8000/post` | HTML com a mensagem do POST |

Para testar o POST no terminal:

```bash
curl.exe -X POST http://127.0.0.1:8000/post
```

## Tratando uma rota não encontrada

O router lança `RouteNotFoundException` quando não há correspondência. A aplicação pode capturá-la para escolher o formato e o status da resposta:

```php
use Firewwdev\Router\Exceptions\RouteNotFoundException;
use Firewwdev\Router\Response;

try {
    $router->dispatch();
} catch (RouteNotFoundException) {
    Response::json(['error' => 'Rota não encontrada'], 404)->send();
}
```

## Testes

Com PHP 8.4.1 ou superior e as dependências de desenvolvimento instaladas, execute:

```bash
vendor/bin/phpunit
```
