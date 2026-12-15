# Changelog

Todas as mudanças relevantes deste projeto serão documentadas neste arquivo.

O formato é baseado em [Keep a Changelog](https://keepachangelog.com/pt-BR/1.1.0/),
e este projeto adota [Semantic Versioning](https://semver.org/lang/pt-BR/).

## [Não publicado]

### Adicionado

- Registro de rotas `GET`, `POST`, `PUT`, `PATCH` e `DELETE`.
- Rotas estáticas e rotas dinâmicas com parâmetros.
- Validação de nomes de parâmetros.
- Rejeição de parâmetros duplicados dentro da mesma rota.
- Rejeição de rotas duplicadas com o mesmo método e URI.
- Comparação de método HTTP e caminho da requisição.
- Ignoramento de query strings na correspondência das rotas.
- Captura e entrega de parâmetros aos handlers.
- Precedência de rotas estáticas sobre rotas dinâmicas.
- Respostas HTML e JSON com status HTTP e cabeçalhos.
- Renderização de páginas estáticas em arquivos `.html` e `.php`.
- Exceções específicas para erros de roteamento, parâmetros, páginas e respostas.
- Informações dos métodos permitidos em `MethodNotAllowedException` para o tratamento de respostas `405`.
- Documentação de tratamento de exceções por aplicações consumidoras.
- Exemplos de uso em `index.php`, `demo/index.php` e `README.md`.

### Corrigido

- Preservação de buffers externos na renderização de páginas.
- Rota estática com query string.
- Vazamento de parâmetros entre rotas candidatas.
- Contrato de resposta inválida do handler.
- Tratamento de método HTTP não permitido.
- Isolamento do teste de renderização do Pager.

### Testes

- Testes para configuração e validação de `Route`.
- Testes para nomes válidos e inválidos de parâmetros.
- Testes para parâmetros duplicados dentro de uma rota.
- Testes para correspondência estática e dinâmica.
- Testes para query strings e URI.
- Testes para todos os métodos HTTP suportados.
- Testes para resposta inválida do handler.
- Testes para `Response::json()`.
- Testes para preservação de buffers externos.
- Testes para rejeição de rotas duplicadas.
- Testes para permitir o mesmo URI em métodos HTTP diferentes.
- Testes para precedência entre rotas estáticas e dinâmicas.
