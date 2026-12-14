<?php

require_once __DIR__ . '/../vendor/autoload.php';

use Firewwdev\Router\Dispatcher;
use Firewwdev\Router\Http\Response;
use Firewwdev\Router\Router;

Router::get('/', static fn (): Response => Response::html(
    '<main style="font:16px system-ui;max-width:620px;margin:10vh auto;padding:28px;color:#e8f0e2;background:#172018;border-radius:16px">'
    . '<small style="color:#c3f56b">FIREWWDEV / ROUTER</small>'
    . '<h1>Rotas simples.<br>Fluxo direto.</h1>'
    . '<p>Exemplo de rotas estáticas, parâmetros e respostas HTTP em PHP.</p>'
    . '<p><a href="/status">GET /status</a> · <a href="/usuarios/42">GET /usuarios/42</a></p>'
    . '<small>GET · POST · PUT · PATCH · DELETE</small></main>'
));

Router::get('/status', static fn (): Response => Response::json(['status' => 'ok']));
Router::get('/usuarios/{id}', static fn (string $id): Response => Response::json(['id' => $id]));
Router::post('/usuarios', static fn (): Response => Response::json(['created' => true], 201));
Router::put('/usuarios/{id}', static fn (string $id): Response => Response::json(['updated' => $id]));
Router::patch('/usuarios/{id}', static fn (string $id): Response => Response::json(['patched' => $id]));
Router::delete('/usuarios/{id}', static fn (string $id): Response => Response::json(['deleted' => $id]));

Dispatcher::dispatch();
