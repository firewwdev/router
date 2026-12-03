# Andamento do projeto

## Visão geral

O projeto é um pequeno router HTTP em PHP. Ele registra rotas com método, URI e callback, compara a requisição atual com as rotas registradas e executa o handler correspondente.

- Linguagem: PHP
- Gerenciador de dependências: Composer
- Namespace: `Firewwdev\Router`
- Autoload PSR-4: `Firewwdev\Router\` -> `src/`

## Estrutura atual

- `src/Route.php`: representa uma rota, valida parâmetros na URI e fornece método, URI, handler e segmentos formatados.
- `src/RouteCollection.php`: mantém e retorna os objetos `Route` registrados.
- `src/HttpMethod.php`: enum com os métodos `GET`, `POST`, `PUT`, `PATCH` e `DELETE`.
- `src/RouteMatcher.php`: usa `REQUEST_METHOD` e o caminho de `REQUEST_URI`, reconhece segmentos dinâmicos como `{nome}` e retorna a rota com seus parâmetros.
- `src/Router.php`: expõe `get()`, `post()`, `put()`, `patch()` e `delete()`, e executa `dispatch()`.
- `tests/RouteMatcherTest.php`: testa parâmetros entre rotas candidatas, múltiplos parâmetros, query string e caminhos/métodos sem correspondência.
- `tests/RouterTest.php`: testa execução do handler, passagem de parâmetros, resposta 404 e despacho dos métodos HTTP suportados.
- `phpunit.xml`: configura o autoload e a pasta de testes do PHPUnit.
- `index.php`: exemplo executável com rotas GET, POST e uma rota dinâmica.
- `README.md`: descreve brevemente as versões planejadas do projeto.
- `composer.json`: configura o autoload PSR-4, o autoload de testes e o PHPUnit como dependência de desenvolvimento.
- `composer.lock`: registra as versões instaladas das dependências.

## Comportamento implementado

- O Composer configura o autoload das classes do projeto.
- `RouteCollection::registerRoute()` registra objetos `Route`.
- `Router` registra rotas GET, POST, PUT, PATCH e DELETE.
- `Router` recebe `RouteCollection` e `RouteMatcher` por injeção no construtor.
- `Route` detecta segmentos dinâmicos no formato `{nome}`.
- `RouteMatcher` compara:
  - o método HTTP da requisição;
  - a quantidade de segmentos da URI;
  - os segmentos estáticos;
  - os segmentos dinâmicos.
- `RouteMatcher` remove a query string de `REQUEST_URI` com `parse_url()` antes de comparar os segmentos.
- Ao encontrar uma rota, o matcher retorna um array com `route` e `parameters`.
- O dispatch executa o handler sem parâmetros para rotas estáticas.
- Para rotas dinâmicas, o dispatch usa o spread operator para passar os parâmetros capturados ao handler.
- Quando não encontra rota, o router envia o status HTTP 404 e a mensagem `Nenhuma rota encontrada.`.
- Um método ou caminho sem rota correspondente retorna 404.
- O exemplo atual define:
  - `GET /oi`: retorna `Requisição do tipo GET.`;
  - `POST /oi`: retorna `Requisição do tipo POST.`;
  - `GET /nome/{nome}`: retorna uma saudação com o nome informado.

## Estado atual

### Concluído

- Estrutura básica das classes do router.
- Autoload PSR-4 configurado pelo Composer.
- Registro de rotas GET, POST, PUT, PATCH e DELETE.
- Representação de métodos HTTP por enum.
- Comparação de método e quantidade de segmentos.
- Suporte a rotas estáticas e dinâmicas.
- Captura de parâmetros de segmentos dinâmicos.
- Execução de callbacks e métodos de controller.
- Resposta 404 sem correspondência.
- Separação do caminho da query string em `RouteMatcher`.
- Exemplo manual em `index.php`.
- Requisição POST real no exemplo validada manualmente.
- Comportamento de URI raiz e barras finais validado manualmente.
- Todos os arquivos PHP principais passaram na verificação de sintaxe.
- PHPUnit configurado para descobrir os testes na pasta `tests/`.
- Suíte PHPUnit aprovada: testes para isolamento e captura de parâmetros, query string, método/caminho incompatível, execução do handler, resposta 404 e despacho de GET, POST, PUT, PATCH e DELETE (13 testes, 20 verificações).
- PHPUnit 13.4.8 executado com PHP 8.4.25; essa versão do PHPUnit requer PHP 8.4.1 ou superior.

### Em andamento

- Ampliar a cobertura automatizada para os demais comportamentos do router.

### Pendências da versão atual

## Próximos passos

1. Depois de estabilizar a versão básica, implementar middleware e outras funcionalidades das versões posteriores.
