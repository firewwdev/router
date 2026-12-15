# Andamento do projeto

## Visão geral

O projeto é um pequeno router HTTP em PHP. Ele registra rotas com método, URI e callback, compara a requisição atual com as rotas registradas e executa o handler correspondente.

- Linguagem: PHP
- Gerenciador de dependências: Composer
- Namespace: `Firewwdev\Router`
- Autoload PSR-4: `Firewwdev\Router\` -> `src/`

## Estrutura atual

- `src/Router/Route.php`: representa uma rota, valida parâmetros na URI e fornece método, URI, handler e segmentos formatados.
- `src/Router/RouteCollection.php`: mantém e retorna os objetos `Route` registrados.
- `src/Enums/HttpMethod.php`: enum com os métodos `GET`, `POST`, `PUT`, `PATCH` e `DELETE`.
- `src/Router/RouteMatcher.php`: usa `REQUEST_METHOD` e o caminho de `REQUEST_URI`, reconhece segmentos dinâmicos como `{nome}` e retorna a rota com seus parâmetros.
- `src/Http/Response.php`: cria respostas HTML ou JSON, define status e cabeçalhos e envia o corpo ao cliente.
- `src/Router.php`: expõe `get()`, `post()`, `put()`, `patch()` e `delete()` e registra as rotas.
- `src/Dispatcher.php`: encontra a rota ou página correspondente, executa o handler e envia o objeto `Response`.
- `src/Pager.php`, `src/Pager/`: registram e encontram páginas estáticas.
- `src/Exceptions/`: contém exceções específicas do router, das páginas e das respostas.
- `tests/RouteTest.php`: valida configuração da rota, nomes válidos e inválidos de parâmetros e parâmetros duplicados.
- `tests/RouteMatcherTest.php`: testa parâmetros entre rotas candidatas, múltiplos parâmetros, query string, método HTTP e caminhos sem correspondência.
- `tests/RouterTest.php`: cobre execução do handler, passagem de parâmetros, rota não encontrada, resposta inválida e métodos HTTP.
- `tests/PagerTest.php`: cobre a renderização de uma página HTML registrada.
- `phpunit.xml`: configura o autoload e a pasta de testes do PHPUnit.
- `index.php`: exemplo executável com rotas GET, POST e uma rota dinâmica.
- `demo/index.php`: demonstra os métodos GET, POST, PUT, PATCH e DELETE.
- `README.md`: explica instalação, uso, rotas de exemplo e execução dos testes.
- `composer.json`: configura o autoload PSR-4, o autoload de testes e o PHPUnit como dependência de desenvolvimento.
- `composer.lock`: registra as versões instaladas das dependências.

## Comportamento implementado

- O Composer configura o autoload das classes do projeto.
- `RouteCollection::registerRoute()` registra objetos `Route`.
- `Router` registra rotas GET, POST, PUT, PATCH e DELETE.
- `Router` mantém uma coleção estática de rotas.
- `Route` detecta segmentos dinâmicos no formato `{nome}`.
- `Route` valida o nome de cada parâmetro:
  - começa com letra ou `_`;
  - contém apenas letras, números ou `_`;
  - não pode ser vazio ou malformado.
- `Route` rejeita parâmetros repetidos na mesma URI com `DuplicateParameterException`.
- `Route` lança `InvalidRouteParameterException` quando encontra um parâmetro com nome ou formato inválido.
- `RouteMatcher` compara:
  - o método HTTP da requisição;
  - a quantidade de segmentos da URI;
  - os segmentos estáticos;
  - os segmentos dinâmicos.
- `RouteMatcher` remove a query string de `REQUEST_URI` com `parse_url()` antes de comparar os segmentos.
- Ao encontrar uma rota, o matcher retorna um array com `route` e `parameters`.
- O dispatch executa o handler sem parâmetros para rotas estáticas.
- Para rotas dinâmicas, o dispatch usa o spread operator para passar os parâmetros capturados ao handler.
- O handler deve retornar um objeto `Response`; qualquer outro tipo causa `InvalidResponseTypeException`.
- `Response::html()` cria respostas HTML e `Response::json()` cria respostas JSON. Ambas aceitam um status HTTP opcional, com `200` como padrão.
- `Response::send()` envia o status, os cabeçalhos e o corpo.
- Quando nenhuma rota corresponde, `dispatch()` lança `RouteNotFoundException`; a aplicação é responsável por capturar a exceção e enviar uma resposta (por exemplo, JSON com status 404).
- Quando o caminho corresponde a uma rota, mas o método não corresponde, `RouteMatcher` lança `MethodNotAllowedException`.
- `Pager` registra páginas estáticas para arquivos `.html` ou `.php`.
- `Page::getHtml()` verifica existência e extensão do arquivo antes de incluir seu conteúdo.
- O exemplo em `index.php` define:
  - `GET /get`: retorna JSON com status 200;
  - `POST /post`: retorna HTML;
  - `GET /nome/{nome}`: retorna HTML com o nome escapado.

## Responsabilidades e respostas

O router localiza a rota e executa seu handler. O handler constrói um objeto `Response`, enquanto `dispatch()` valida e envia esse objeto. A aplicação continua responsável por decidir o conteúdo e status adequados para cada endpoint e por tratar exceções de roteamento.

Exemplos de responsabilidades:

| Responsabilidade | Responsável |
|---|---|
| Registrar e encontrar rotas | Biblioteca |
| Executar o handler da rota | Biblioteca |
| Criar resposta HTML ou JSON | Handler da aplicação, usando `Response` |
| Enviar status, cabeçalhos e corpo da resposta | `Response`, chamado pelo router |
| Tratar ausência de rota e definir sua resposta HTTP | Aplicação, capturando `RouteNotFoundException` |
| Tratar exceções de resposta inválida | Aplicação |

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
- Respostas HTML e JSON por meio da classe `Response`.
- Definição de status HTTP e cabeçalhos nas respostas.
- Validação do tipo retornado pelo handler.
- Exceção `RouteNotFoundException` quando não há rota correspondente.
- Separação do caminho da query string em `RouteMatcher`.
- Exemplo em `index.php` com handlers que retornam `Response`.
- Comportamento de URI raiz e barras finais validado manualmente.
- PHPUnit configurado para descobrir os testes na pasta `tests/`.
- Suíte atualizada com 37 testes e 54 assertions.
- Teste 405 corrigido para esperar `MethodNotAllowedException` quando o caminho existe com outro método HTTP.
- Testes adicionados para validar nomes válidos e inválidos de parâmetros.
- Testes adicionados para rejeitar parâmetros duplicados.
- Documentado no README como aplicações consumidoras podem tratar exceções e escolher respostas HTTP.
- Testes adicionados para `Response::json()`: status padrão, status personalizado, corpo, cabeçalhos e erro de codificação.
- Testes adicionados para preservar buffers externos existentes durante a renderização de páginas.
- Testes adicionados para verificar duplicidade de rotas e permitir o mesmo URI em métodos diferentes.
- Precedência entre rotas estáticas e dinâmicas implementada no dispatcher.
- Testes adicionados para validar a precedência da rota estática nas duas ordens de registro.
- Teste do Pager isolado em processo separado para evitar que o tratamento de buffers afete a suíte principal.
- PHPUnit 13.4.8 executado com PHP 8.4.25; essa versão do PHPUnit requer PHP 8.4.1 ou superior.

## Próximos passos

1. Fazer `MethodNotAllowedException` informar os métodos permitidos para a aplicação consumidor capturar e aplicar o cabeçalho `Allow` na resposta `405`.
2. Depois de estabilizar a versão básica, avaliar middleware e outras funcionalidades futuras.
