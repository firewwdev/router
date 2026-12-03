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
- Na implementação atual, quando não encontra rota, o router envia o status HTTP 404 sem corpo de resposta.
- Um método ou caminho sem rota correspondente retorna 404.
- O exemplo atual define:
  - `GET /get`: retorna `Requisição do tipo GET.`;
  - `POST /post`: retorna `Requisição do tipo POST.`;
  - `GET /nome/{nome}`: retorna uma saudação com o nome informado.

## Responsabilidades e respostas

O router deve ficar responsável por identificar a rota correspondente e executar seu handler.
A conversão do resultado da aplicação em HTML ou JSON, assim como a definição final dos status HTTP, pertence à camada que usa a biblioteca.

- A biblioteca pode lançar exceções específicas, como rota não encontrada ou método não permitido.
- A aplicação pode capturar essas exceções e escolher o formato da resposta.
- O mesmo handler pode fornecer dados para uma resposta HTML ou JSON.
- Respostas JSON podem definir `Content-Type: application/json`, status HTTP com `http_response_code()` e um corpo criado com `json_encode()`.
- O `dispatch()` pode ser evoluído para retornar o resultado do handler em vez de executar `echo` diretamente, tornando o router reutilizável em aplicações web e APIs.

Exemplos de responsabilidades:

| Responsabilidade | Responsável |
|---|---|
| Registrar e encontrar rotas | Biblioteca |
| Executar o handler da rota | Biblioteca |
| Informar que nenhuma rota corresponde | Biblioteca, por retorno ou exceção |
| Definir status HTTP | Aplicação |
| Definir resposta HTML ou JSON | Aplicação |
| Registrar erros internos | Aplicação |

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
- Suíte PHPUnit: testes para isolamento e captura de parâmetros, query string, método/caminho incompatível, execução do handler, resposta 404 sem corpo e despacho de GET, POST, PUT, PATCH e DELETE (13 testes, 20 verificações).
- PHPUnit 13.4.8 executado com PHP 8.4.25; essa versão do PHPUnit requer PHP 8.4.1 ou superior.

### Em andamento

- Ampliar a cobertura automatizada para os demais comportamentos do router.
- Separar a saída HTTP da biblioteca para permitir respostas em HTML e JSON sem acoplamento.
- Avaliar o uso de exceções para rota não encontrada, método não permitido e handlers inválidos.

## Próximos passos

1. Permitir que `dispatch()` retorne o resultado do handler em vez de enviar diretamente com `echo`.
2. Criar exceções específicas para erros de rota e validações de configuração.
3. Excluir o envio direto de `http_response_code()` do núcleo da biblioteca.
4. Documentar no exemplo de uso como capturar exceções e montar respostas HTTP ou JSON.
5. Implementar detecção de método não permitido com resposta 405 e cabeçalho `Allow`.
6. Depois de estabilizar a versão básica, implementar middleware e outras funcionalidades das versões posteriores.
