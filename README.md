# Router PHP

Router HTTP simples em PHP para registrar rotas, comparar método e URI e executar callbacks.

## Recursos

- Rotas estáticas e dinâmicas, com parâmetros como `/usuarios/{id}`.
- Métodos HTTP: GET, POST, PUT, PATCH e DELETE.
- Resposta HTTP 404 quando nenhuma rota corresponde.
- Callbacks e métodos de controllers como handlers.

## Requisitos

- PHP 8.1 ou superior, abaixo da versão 9.
- Composer.

> Para executar os testes de desenvolvimento com PHPUnit 13, use PHP 8.4.1 ou superior. A biblioteca em si requer PHP 8.1 ou superior.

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

### Instalando diretamente do GitHub com Composer

Enquanto o pacote não estiver publicado no Packagist, adicione o repositório GitHub à configuração do seu projeto e instale a branch `main`:

```bash
composer config repositories.router vcs https://github.com/firewwdev/router
composer require gabriel.santos/router:dev-main
```

Quando o pacote estiver publicado no Packagist, a instalação poderá ser feita diretamente pelo nome e pela versão publicada:

```bash
composer require gabriel.santos/router
```

## Uso básico

Crie um router, registre rotas e execute `dispatch()`:

```php
<?php

require __DIR__ . '/vendor/autoload.php';

use Firewwdev\Router\RouteCollection;
use Firewwdev\Router\RouteMatcher;
use Firewwdev\Router\Router;

$router = new Router(
    new RouteCollection(),
    new RouteMatcher()
);

$router->get('/oi', static fn (): string => 'Olá!');
$router->get(
    '/usuarios/{nome}',
    static fn (string $nome): string => "Olá, {$nome}!"
);

$router->dispatch();
```

O nome dentro de `{}` é capturado da URI e passado como argumento ao handler.

## Executando o exemplo

Depois de clonar o repositório e instalar as dependências, inicie o servidor PHP embutido na raiz do projeto:

```bash
php -S 127.0.0.1:8000 index.php
```

Experimente as rotas do exemplo:

| Método | URL | Resultado |
|---|---|---|
| GET | `http://127.0.0.1:8000/oi` | Mensagem de resposta GET |
| GET | `http://127.0.0.1:8000/nome/Gabriel` | Saudação com o nome informado |
| POST | `http://127.0.0.1:8000/oi` | Mensagem de resposta POST |

Para testar o POST no terminal:

```bash
curl.exe -X POST http://127.0.0.1:8000/oi
```

## Demonstrações

### Rota GET `/oi`

> Espaço reservado para a captura de tela da resposta GET.

### Rota dinâmica `/nome/{nome}`

> Espaço reservado para a captura de tela da rota dinâmica.

### Rota POST `/oi`

> Espaço reservado para a captura de tela da resposta POST.

## Testes

Os testes automatizados usam PHPUnit. Com PHP 8.4.1 ou superior e as dependências instaladas, execute:

```bash
vendor/bin/phpunit
```
