<?php

namespace Firewwdev\Router\Tests;

use Firewwdev\Router\Dispatcher;
use Firewwdev\Router\Exceptions\InvalidResponseTypeException;
use Firewwdev\Router\Exceptions\RouteNotFoundException;
use Firewwdev\Router\Http\Response;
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
        $_SERVER['REQUEST_URI'] = '/test-dispatch-executes';
        $handlerCalls = 0;

        Router::get(
            '/test-dispatch-executes',
            static function () use (&$handlerCalls): Response {
                $handlerCalls++;

                return Response::html('Hello');
            }
        );

        self::assertSame('Hello', $this->dispatchAndCapture());
        self::assertSame(1, $handlerCalls);
    }

    public function testDispatchPassesCapturedParametersToHandler(): void
    {
        $_SERVER['REQUEST_URI'] = '/test-users/Gabriel';

        Router::get(
            '/test-users/{name}',
            static fn (string $name): Response => Response::html("Hello, {$name}")
        );

        self::assertSame('Hello, Gabriel', $this->dispatchAndCapture());
    }

    public function testDispatchThrowsWhenNoRouteMatches(): void
    {
        $_SERVER['REQUEST_URI'] = '/test-route-not-found';

        $this->expectException(RouteNotFoundException::class);
        Dispatcher::dispatch();
    }

    public function testDispatchRejectsHandlersThatDoNotReturnResponse(): void
    {
        $_SERVER['REQUEST_URI'] = '/test-invalid-response';

        Router::get(
            '/test-invalid-response',
            static fn (): string => 'Not a response'
        );

        $this->expectException(InvalidResponseTypeException::class);
        Dispatcher::dispatch();
    }

    #[DataProvider('supportedMethods')]
    public function testDispatchesRoutesForEachSupportedMethod(
        string $requestMethod,
        string $registrationMethod
    ): void {
        $path = '/test-method-' . strtolower($requestMethod);
        $_SERVER['REQUEST_METHOD'] = $requestMethod;
        $_SERVER['REQUEST_URI'] = $path;

        Router::{$registrationMethod}(
            $path,
            static fn (): Response => Response::html($requestMethod)
        );

        self::assertSame($requestMethod, $this->dispatchAndCapture());
    }

    public function testStaticRouteHasPrecedenceWhenRegisteredAfterDynamicRoute(): void
    {
        $_SERVER['REQUEST_URI'] = '/test-precedence/new';

        Router::get(
            '/test-precedence/{id}',
            static fn (string $id): Response => Response::html("dynamic:{$id}")
        );
        Router::get(
            '/test-precedence/new',
            static fn (): Response => Response::html('static')
        );

        self::assertSame('static', $this->dispatchAndCapture());
    }

    public function testStaticRouteHasPrecedenceWhenRegisteredBeforeDynamicRoute(): void
    {
        $_SERVER['REQUEST_URI'] = '/test-precedence-before/new';

        Router::get(
            '/test-precedence-before/new',
            static fn (): Response => Response::html('static')
        );
        Router::get(
            '/test-precedence-before/{id}',
            static fn (string $id): Response => Response::html("dynamic:{$id}")
        );

        self::assertSame('static', $this->dispatchAndCapture());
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

    private function dispatchAndCapture(): string
    {
        ob_start();
        Dispatcher::dispatch();

        return ob_get_clean();
    }
}
