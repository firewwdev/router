# Andamento do projeto

## Regra contra excesso de funcionalidade

Antes de adicionar algo, avaliar:

1. Isso é necessário para o Router funcionar?
2. Isso está dentro da versão atual?
3. Existe alguma tarefa mais importante pendente?

## Concluído

- Configuração do Composer e autoload.
- Classes `Route` e `RouteCollection` para representar e registrar rotas.
- Formatação da URI em segmentos e identificação de segmentos de parâmetro, como `{nome}`.
- Enum `HttpMethod` com os métodos HTTP iniciais.
- API básica `Router::get()` para registrar rotas GET.
- API `Router::post()` para registrar rotas POST.
- Estrutura inicial de `Router::dispatch()`.
- `RouteMatcher` compara o método HTTP e os segmentos da requisição com os de cada rota, reconhecendo parâmetros.
- Os parâmetros são armazenados separadamente para cada rota candidata.
- O matcher retorna a rota encontrada e seus parâmetros, ou `null` se não houver correspondência.
- O `dispatch()` chama o matcher uma vez, executa o handler encontrado e passa os parâmetros capturados.
- Quando não há correspondência, o `dispatch()` define o status HTTP 404 e informa que nenhuma rota foi encontrada.
- Atualmente, o Router registra rotas GET e POST; métodos sem rota correspondente, como PUT ou DELETE, retornam 404.
- Exemplo no `index.php` com rotas GET estática (`/oi`) e dinâmica (`/nome/{nome}`), além de uma rota POST (`/oi`).
- Teste manual das rotas de exemplo e de uma requisição sem correspondência.
- Teste manual confirmando que métodos além de GET e POST não encontram rota e retornam 404.

## Em andamento

- Validar que parâmetros de uma rota que falha não aparecem no resultado de outra rota candidata.

## Pendências da versão atual

- Separar o caminho da query string antes de comparar a URI; `REQUEST_URI` pode conter ambos.

## Próximos passos

1. Testar que parâmetros de uma rota que falha não aparecem no resultado de outra rota candidata.
2. Separar caminho e query string no matcher.
3. Validar o comportamento da rota POST com uma requisição POST.
4. Depois da versão básica estar estável, avançar para middleware e funcionalidades planejadas para versões posteriores.
