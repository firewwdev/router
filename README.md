# 🔀 Firewwdev Router

Um roteador HTTP pequeno para PHP. O projeto registra rotas e páginas, identifica o método e o caminho da requisição e envia a resposta correspondente.

## ✨ Estado atual

- Rotas `GET`, `POST`, `PUT`, `PATCH` e `DELETE`.
- Rotas estáticas e parâmetros dinâmicos, como `/usuarios/{id}`.
- Validação de nomes de parâmetros e rejeição de parâmetros duplicados.
- Captura de parâmetros e entrega deles ao callable registrado.
- Comparação do método HTTP e do caminho da requisição.
- Query string ignorada na comparação do caminho.
- Exceção `405` quando o caminho existe, mas o método HTTP não é permitido.
- Páginas estáticas servidas por arquivos `.html` ou `.php` em requisições `GET`.
- Respostas HTML e JSON com status HTTP.
- Exceções específicas para parâmetros, métodos, rotas, páginas e respostas.
- Autoload PSR-4 via Composer.

## 📋 Requisitos

- PHP `>= 8.1` e `< 9.0`.
- Composer.
- PHP compatível com PHPUnit 13 para executar a suíte de testes.

## 📦 Instalação

### Como dependência

```bash
composer require fireww.dev/router
```

### A partir do repositório

```bash
git clone https://github.com/firewwdev/router.git
cd router
composer install
```

## 🚀 Uso básico

Registre as rotas antes de chamar `Dispatcher::dispatch()`. Não é necessário instanciar `Router`, `Pager` ou `RouteCollection` manualmente.

```php
<?php

require __DIR__ . '/vendor/autoload.php';

use Firewwdev\Router\Dispatcher;
use Firewwdev\Router\Http\Response;
use Firewwdev\Router\Router;

Router::get('/status', static fn (): Response =>
    Response::json(['status' => 'ok'])
);

Router::get('/usuarios/{id}', static fn (string $id): Response =>
    Response::json(['id' => $id])
);

Router::post('/usuarios', static fn (): Response =>
    Response::json(['created' => true], 201)
);

Dispatcher::dispatch();
```

Os métodos disponíveis são:

```php
Router::get($uri, $handler);
Router::post($uri, $handler);
Router::put($uri, $handler);
Router::patch($uri, $handler);
Router::delete($uri, $handler);
```

## 🧩 Parâmetros de rota

Parâmetros são definidos entre chaves:

```php
Router::get('/usuarios/{id}', static fn (string $id): Response =>
    Response::json(['id' => $id])
);
```

O nome do parâmetro deve:

- Começar com uma letra ou `_`.
- Conter apenas letras, números ou `_`.
- Não ser repetido na mesma rota.

Exemplos válidos:

```php
'/usuarios/{id}'
'/usuarios/{user_id}'
'/usuarios/{_id}'
'/usuarios/{id123}'
```

Exemplos inválidos:

```php
'/usuarios/{}'
'/usuarios/{1id}'
'/usuarios/{user-id}'
'/usuarios/{id'
'/usuarios/id}'
'/usuarios/{{id}}'
'/usuarios/{id}/posts/{id}' // parâmetro duplicado
```

Rotas inválidas ou com parâmetros duplicados lançam `InvalidRouteParameterException` ou `DuplicateParameterException` durante a construção da rota.

O parâmetro capturado é enviado ao handler pela mesma ordem em que aparece na URI:

```php
Router::get(
    '/usuarios/{userId}/posts/{postId}',
    static fn (string $userId, string $postId): Response =>
        Response::json(['userId' => $userId, 'postId' => $postId])
);
```

A query string não participa da correspondência:

```text
/status?detalhado=1
```

corresponde a:

```text
/status
```

## 📨 Respostas

Todo handler de rota deve retornar um objeto `Response`.

```php
Response::html('<h1>Olá!</h1>');
Response::html('<h1>Criado</h1>', 201);
Response::json(['status' => 'ok']);
Response::json(['error' => 'Inválido'], 422);
```

- `Response::html()` define `Content-Type: text/html; charset=UTF-8`.
- `Response::json()` define `Content-Type: application/json`.
- O segundo argumento informa o status HTTP.

Se o handler retornar outro tipo, o dispatcher lança `InvalidResponseTypeException`.

## 📄 Páginas

`Pager::page()` associa uma URL estática a um arquivo `.html` ou `.php`. Páginas são atendidas apenas por `GET`.

```php
use Firewwdev\Router\Pager;

Pager::page('/sobre', __DIR__ . '/views/sobre.html');
Pager::page('/inicio', __DIR__ . '/views/inicio.php');
```

Ao atender a URL, o Pager inclui o arquivo e envia o conteúdo como resposta HTML.

## ⚠️ Exceções

O dispatcher não converte exceções automaticamente em respostas HTTP. A aplicação pode capturá-las e montar uma resposta apropriada.

| Exceção | Situação |
|---|---|
| `RouteNotFoundException` | Nenhuma rota ou página corresponde à requisição |
| `MethodNotAllowedException` | A rota existe, mas o método HTTP não corresponde |
| `InvalidRouteParameterException` | Nome ou formato inválido em um parâmetro da rota |
| `DuplicateParameterException` | O mesmo parâmetro aparece mais de uma vez na rota |
| `InvalidResponseTypeException` | O handler não retornou `Response` |
| `RouteCollisionException` | Rota e página têm método e URI idênticos |
| `FileNotFoundException` | Arquivo da página não existe |
| `InvalidFileExtensionException` | A página não possui extensão `.html` ou `.php` |

### Tratando exceções na aplicação

A biblioteca lança exceções, mas não define automaticamente como a aplicação deve convertê-las em respostas HTTP. Os códigos e o formato abaixo são apenas um exemplo; cada aplicação pode escolher o comportamento adequado.

| Exceção | Código HTTP sugerido | Resposta sugerida |
|---|---:|---|
| `RouteNotFoundException` | `404 Not Found` | Rota não encontrada |
| `MethodNotAllowedException` | `405 Method Not Allowed` | Método HTTP não permitido |
| `InvalidResponseTypeException` | `500 Internal Server Error` | O handler retornou um tipo inválido |
| `InvalidRouteParameterException` | `500 Internal Server Error` | O parâmetro da rota é inválido |
| `DuplicateParameterException` | `500 Internal Server Error` | A rota contém parâmetros duplicados |
| `RouteCollisionException` | `500 Internal Server Error` | Existe uma colisão entre rota e página |
| `FileNotFoundException` | `500 Internal Server Error` | Arquivo da página não encontrado |
| `InvalidFileExtensionException` | `500 Internal Server Error` | Extensão de página inválida |

Exemplo com respostas JSON:

```php
use Firewwdev\Router\Dispatcher;
use Firewwdev\Router\Exceptions\DuplicateParameterException;
use Firewwdev\Router\Exceptions\FileNotFoundException;
use Firewwdev\Router\Exceptions\InvalidFileExtensionException;
use Firewwdev\Router\Exceptions\InvalidResponseTypeException;
use Firewwdev\Router\Exceptions\InvalidRouteParameterException;
use Firewwdev\Router\Exceptions\MethodNotAllowedException;
use Firewwdev\Router\Exceptions\RouteCollisionException;
use Firewwdev\Router\Exceptions\RouteNotFoundException;
use Firewwdev\Router\Http\Response;
use Throwable;

try {
    Dispatcher::dispatch();
} catch (RouteNotFoundException $exception) {
    Response::json(['error' => $exception->getMessage()], 404)->send();
} catch (MethodNotAllowedException $exception) {
    header('Allow: ' . implode(', ', $exception->getAllowedMethods()));

    Response::json(['error' => $exception->getMessage()], 405)->send();
} catch (
    InvalidResponseTypeException |
    InvalidRouteParameterException |
    DuplicateParameterException |
    RouteCollisionException |
    FileNotFoundException |
    InvalidFileExtensionException $exception
) {
    Response::json(['error' => $exception->getMessage()], 500)->send();
} catch (Throwable $exception) {
    Response::json(['error' => 'Erro interno do servidor'], 500)->send();
}
```

## ▶️ Executar os exemplos

### Servidor da raiz

```bash
php -S 127.0.0.1:8000 index.php
```

O [index.php](./index.php) atual demonstra rotas `GET` e `POST`, parâmetros e uma página HTML.

### Demo de rotas

```bash
php -S 127.0.0.1:8000 demo/index.php
```

A demo cobre:

| Método | Caminho | Resposta |
|---|---|---|
| `GET` | `/` | Página HTML |
| `GET` | `/status` | JSON com status |
| `GET` | `/usuarios/{id}` | JSON com o parâmetro capturado |
| `POST` | `/usuarios` | JSON de criação |
| `PUT` | `/usuarios/{id}` | JSON de atualização |
| `PATCH` | `/usuarios/{id}` | JSON de alteração parcial |
| `DELETE` | `/usuarios/{id}` | JSON de exclusão |

Exemplo:

```bash
curl.exe -X POST http://127.0.0.1:8000/usuarios
```

## 🧪 Testes automatizados

Instale as dependências de desenvolvimento:

```bash
composer install
```

Execute toda a suíte:

```bash
vendor/bin/phpunit --configuration phpunit.xml
```

### Cobertura atual

A suíte contém **29 testes e 43 assertions**, cobrindo:

- Configuração e validação da classe `Route`.
- Nomes válidos e inválidos de parâmetros.
- Rejeição de parâmetros duplicados.
- Execução de handlers correspondentes.
- Entrega de parâmetros ao handler.
- Rota estática com query string.
- Falha quando o método HTTP não corresponde.
- Falha quando o caminho não corresponde.
- Métodos `GET`, `POST`, `PUT`, `PATCH` e `DELETE`.
- Resposta rejeitada quando o handler não retorna `Response`.
- Renderização de páginas HTML.

## 📁 Estrutura principal

```text
src/
├── Dispatcher.php
├── Router.php
├── Helper/
├── Http/
├── Pager/
├── Router/
└── Exceptions/
tests/
├── RouteTest.php
├── RouteMatcherTest.php
├── RouterTest.php
└── PagerTest.php
```
