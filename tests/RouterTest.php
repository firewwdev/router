<?php

namespace Firewwdev\Router\Tests;

use Firewwdev\Router\RouteCollection;
use Firewwdev\Router\RouteMatcher;
use Firewwdev\Router\Router;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class RouterTest extends TestCase
{
    private array $originalServer;

    private int|false $originalResponseCode;

    protected function setUp(): void
    {
        parent::setUp();

        $this->originalServer = $_SERVER;
        $this->originalResponseCode = http_response_code();
        $_SERVER['REQUEST_METHOD'] = 'GET';
        $_SERVER['REQUEST_URI'] = '/';
        http_response_code(200);
    }

    protected function tearDown(): void
    {
        $_SERVER = $this->originalServer;

        if (is_int($this->originalResponseCode)) {
            http_response_code($this->originalResponseCode);
        }

        parent::tearDown();
    }

    public function testDispatchExecutesMatchedHandler(): void
    {
        $_SERVER['REQUEST_URI'] = '/greeting';
        $handlerCalls = 0;
        $router = $this->createRouter();
        $router->get('/greeting', static function () use (&$handlerCalls): string {
            $handlerCalls++;

            return 'Hello';
        });

        $output = $this->dispatchAndCapture($router);

        self::assertSame('Hello', $output);
        self::assertSame(1, $handlerCalls);
    }

    public function testDispatchPassesCapturedParametersToHandler(): void
    {
        $_SERVER['REQUEST_URI'] = '/users/Gabriel';
        $router = $this->createRouter();
        $router->get(
            '/users/{name}',
            static fn (string $name): string => "Hello, {$name}"
        );

        self::assertSame('Hello, Gabriel', $this->dispatchAndCapture($router));
    }

    public function testDispatchReturnsNotFoundWhenNoRouteMatches(): void
    {
        $_SERVER['REQUEST_URI'] = '/missing';
        $router = $this->createRouter();

        $output = $this->dispatchAndCapture($router);

        self::assertSame(404, http_response_code());
        self::assertSame('Nenhuma rota encontrada.', $output);
    }

    #[DataProvider('supportedMethods')]
    public function testDispatchesRoutesForEachSupportedMethod(
        string $requestMethod,
        string $registrationMethod
    ): void {
        $_SERVER['REQUEST_METHOD'] = $requestMethod;
        $_SERVER['REQUEST_URI'] = '/resource';
        $router = $this->createRouter();
        $router->{$registrationMethod}('/resource', static fn (): string => $requestMethod);

        self::assertSame($requestMethod, $this->dispatchAndCapture($router));
    }

    public static function supportedMethods(): array
    {
        return [
            'GET' => ['GET', 'get'],
            'POST' => ['POST', 'post'],
            'PUT' => ['PUT', 'put'],
            'PATCH' => ['PATCH', 'patch'],
            'DELETE' => ['DELETE', 'delete'],
        ];
    }

    private function createRouter(): Router
    {
        return new Router(new RouteCollection(), new RouteMatcher());
    }

    private function dispatchAndCapture(Router $router): string
    {
        ob_start();
        $router->dispatch();

        return ob_get_clean();
    }
}
