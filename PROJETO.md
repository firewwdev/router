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
- `src/Response.php`: cria respostas HTML ou JSON, define status e cabeçalhos e envia o corpo ao cliente.
- `src/Router.php`: expõe `get()`, `post()`, `put()`, `patch()` e `delete()`, executa `dispatch()` e exige que o handler retorne `Response`.
- `src/Exceptions/`: contém exceções para rota não encontrada e tipo de resposta inválido.
- `tests/RouteMatcherTest.php`: testa parâmetros entre rotas candidatas, múltiplos parâmetros, query string e caminhos/métodos sem correspondência.
- `tests/RouterTest.php`: cobre execução do handler, passagem de parâmetros, rota não encontrada e métodos HTTP. Parte dos testes ainda usa handlers que retornam strings e precisa ser atualizada para o contrato atual de `Response`.
- `phpunit.xml`: configura o autoload e a pasta de testes do PHPUnit.
- `index.php`: exemplo executável com rotas GET, POST e uma rota dinâmica.
- `README.md`: explica instalação, uso, rotas de exemplo e execução dos testes.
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
- O handler deve retornar um objeto `Response`; qualquer outro tipo causa `InvalidResponseTypeException`.
- `Response::html()` cria respostas HTML e `Response::json()` cria respostas JSON. Ambas aceitam um status HTTP opcional, com `200` como padrão.
- `Response::send()` envia o status, os cabeçalhos e o corpo.
- Quando nenhuma rota corresponde, `dispatch()` lança `RouteNotFoundException`; a aplicação é responsável por capturar a exceção e enviar uma resposta (por exemplo, JSON com status 404).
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
- Todos os arquivos PHP principais passaram na verificação de sintaxe.
- PHPUnit configurado para descobrir os testes na pasta `tests/`.
- A suíte PHPUnit existente precisa ser alinhada ao contrato de `Response`: vários testes ainda esperam que handlers retornem strings e que a rota ausente defina diretamente o status 404.
- PHPUnit 13.4.8 executado com PHP 8.4.25; essa versão do PHPUnit requer PHP 8.4.1 ou superior.

### Em andamento

- Atualizar e ampliar os testes automatizados para as respostas HTML/JSON, status, cabeçalhos, handlers inválidos e exceção de rota não encontrada.
- Definir o tratamento padrão de exceções na aplicação que consome a biblioteca.

## Próximos passos

1. Atualizar os testes para validar o contrato atual de `Response`.
2. Documentar ou fornecer um tratamento padrão para exceções de rota não encontrada.
3. Implementar detecção de método não permitido com resposta 405 e cabeçalho `Allow`.
4. Depois de estabilizar a versão básica, avaliar middleware e outras funcionalidades futuras.
