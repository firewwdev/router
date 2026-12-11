# 🔀 Firewwdev Router

Um roteador HTTP pequeno para PHP. Registra rotas e páginas, compara o método e o caminho da requisição e envia a resposta correspondente.

## ✨ Funcionalidades

- Rotas `GET`, `POST`, `PUT`, `PATCH` e `DELETE`.
- Parâmetros em segmentos de rota, como `/usuarios/{id}`.
- Páginas estáticas servidas por arquivos `.html` ou `.php` (somente `GET`).
- Respostas HTML e JSON com status HTTP.
- Exceções específicas para rota ausente, resposta inválida e problemas ao carregar páginas.
- Autoload PSR-4 via Composer.

## 📋 Requisitos

- PHP `>= 8.1` e `< 9.0`.
- Composer.
- PHP `>= 8.4.1` para executar os testes com PHPUnit 13.

## 📦 Instalação

### Como dependência Composer

```bash
composer require fireww.dev/router
```

### A partir do repositório

```bash
git clone https://github.com/firewwdev/router.git
cd router
composer install
```

## 🚀 Uso

Registre as rotas e páginas antes de chamar `Dispatcher::dispatch()`. As coleções são inicializadas automaticamente; não é necessário instanciar `Router` ou `Pager`.

```php
<?php

require __DIR__ . '/vendor/autoload.php';

use Firewwdev\Router\Dispatcher;
use Firewwdev\Router\Http\Response;
use Firewwdev\Router\Pager;
use Firewwdev\Router\Router;

final class UserController
{
    public function show(string $id): Response
    {
        return Response::json([
            'id' => $id,
            'name' => 'Gabriel',
        ]);
    }

    public function create(): Response
    {
        return Response::json(['created' => true], 201);
    }
}

$users = new UserController();

Router::get('/usuarios/{id}', [$users, 'show']);
Router::post('/usuarios', [$users, 'create']);
Router::get('/status', static fn (): Response =>
    Response::json(['status' => 'ok'])
);

Pager::page('/ajuda', __DIR__ . '/views/ajuda.html');

Dispatcher::dispatch();
```

O parâmetro da rota deve ter o mesmo nome do argumento do handler. Por exemplo, `{id}` é entregue ao argumento `$id`. A query string não faz parte da comparação do caminho: `/status?detalhado=1` corresponde a `/status`.

### 📨 Respostas

Todo handler de rota deve retornar um objeto `Response`. O dispatcher envia o status, os cabeçalhos e o corpo dessa resposta.

```php
Response::html('<h1>Olá!</h1>');                 // HTML, status 200
Response::html('<h1>Criado</h1>', 201);          // HTML, status 201
Response::json(['status' => 'ok']);               // JSON, status 200
Response::json(['error' => 'Inválido'], 422);     // JSON, status 422
```

`Response::html()` define `Content-Type: text/html; charset=UTF-8`; `Response::json()` define `Content-Type: application/json`.

### 📄 Páginas

`Pager::page()` associa um caminho de URL a um arquivo `.html` ou `.php`. Ao atender a URL, o Pager inclui o arquivo, captura o HTML gerado e o envia como resposta.

```php
Pager::page('/sobre', __DIR__ . '/views/sobre.html');
```

Páginas PHP são executadas pelo servidor. Registre apenas arquivos confiáveis. Páginas são atendidas por `GET` e não aceitam parâmetros dinâmicos.

## ⚠️ Tratamento de erros

O dispatcher não converte exceções automaticamente em respostas HTTP. A aplicação decide como apresentá-las. Uma rota ausente lança `RouteNotFoundException`; outros erros comuns incluem handler que não retorna `Response`, rota e página que correspondem à mesma requisição, arquivo inexistente ou extensão não suportada.

```php
use Firewwdev\Router\Exceptions\FileNotFoundException;
use Firewwdev\Router\Exceptions\IdenticalUriException;
use Firewwdev\Router\Exceptions\InvalidFileExtensionException;
use Firewwdev\Router\Exceptions\InvalidResponseTypeException;
use Firewwdev\Router\Exceptions\RouteNotFoundException;

try {
    Dispatcher::dispatch();
} catch (RouteNotFoundException $exception) {
    Response::json(['error' => 'Rota não encontrada'], 404)->send();
} catch (
    InvalidResponseTypeException |
    IdenticalUriException |
    FileNotFoundException |
    InvalidFileExtensionException $exception
) {
    error_log($exception->getMessage());
    Response::json(['error' => 'Erro interno do servidor'], 500)->send();
}
```

Se uma rota e uma página corresponderem à mesma requisição, o dispatcher lança `IdenticalUriException`. Evite registrar padrões que possam se sobrepor.

## ▶️ Executar o exemplo

Na raiz do projeto:

```bash
php -S 127.0.0.1:8000 index.php
```

O exemplo define:

| Método | Caminho | Resposta |
|---|---|---|
| `GET` | `/get` | JSON de exemplo |
| `GET` | `/nome/Gabriel` | HTML com o nome escapado |
| `POST` | `/post` | HTML de confirmação |
| `GET` | `/home` | Página registrada pelo Pager |

Teste o endpoint POST:

```bash
curl.exe -X POST http://127.0.0.1:8000/post
```

> O Pager aceita `.html` e `.php`, mas não `.htm`. O arquivo registrado para `/home` no `index.php` deve usar uma extensão aceita.

## 🧪 Testes

Instale as dependências de desenvolvimento e execute:

```bash
composer install
vendor/bin/phpunit
```

> A suíte de testes ainda contém casos baseados numa API anterior; atualize-os para o dispatcher e o contrato de `Response` atuais antes de considerar o resultado da suíte como validação do comportamento presente.
