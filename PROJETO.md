ANDAMENTO DO PROJETO

Regra contra excesso de funcionalidade / anti-overengineering

1. Isso é necessário para o Router funcionar?
2. Isso está dentro da versão atual?
3. Existe alguma tarefa mais importante pendente?

Concluído:

- configuração do composer e autoload
- adicionar o objeto Route na lista da classe RouteCollection
- formatador de Uri em route
- verificador se a Uri contém parâmetro em route
- criação do enum HttpMethod com os métodos HTTP iniciais
- criação da API básica Router::get()
- criação da estrutura inicial de dispatch
- criação da classe RouteMatcher com a leitura inicial da URI
- exemplo inicial de rota dinâmica e execução de callable no index.php

Em andamento:

- implementação do RouteMatcher
- correção da integração entre RouteMatcher e Router::dispatch()

Precisa terminar na versão atual (v0.1):

- comparar o método HTTP da requisição com o método da rota
- comparar a URI da requisição com os segmentos da rota
- registrar a rota POST no Router
- fazer o RouteMatcher retornar a rota encontrada
- fazer o RouteMatcher retornar null quando não houver correspondência
- executar o handler encontrado pelo dispatch
- retornar uma resposta 404 quando nenhuma rota corresponder
- remover os comandos temporários de depuração (var_dump e echo usados no desenvolvimento)

O que fazer depois:

1. finalizar e validar o v0.1 com rotas estáticas usando GET
2. implementar o registro e tratamento de POST
3. avançar para o v0.2: reconhecer segmentos {parametro} na URI
4. extrair os parâmetros e enviá-los para o callable do handler
5. testar o retorno de closures e métodos de controllers
6. só depois adicionar middleware e funcionalidades avançadas do v0.3
