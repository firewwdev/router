<?php

namespace Firewwdev\Router\Tests;

use Firewwdev\Router\Enums\HttpMethod;
use Firewwdev\Router\Exceptions\DuplicateParameterException;
use Firewwdev\Router\Exceptions\InvalidRouteParameterException;
use Firewwdev\Router\Router\Route;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class RouteTest extends TestCase
{
    public function testStoresRouteConfiguration(): void
    {
        $handler = static fn (): string => 'ok';
        $route = new Route(HttpMethod::POST, '/users/{userId}', $handler);

        self::assertSame(HttpMethod::POST, $route->getMethod());
        self::assertSame('/users/{userId}', $route->getUri());
        self::assertSame(['users', '{userId}'], $route->getFormatedUri());
        self::assertSame($handler, $route->getHandler());
        self::assertTrue($route->getHasParameters());
        self::assertSame($route, $route->returnSelf());
    }

    public function testStaticRouteHasNoParameters(): void
    {
        $route = new Route(
            HttpMethod::GET,
            '/health',
            static fn (): string => 'ok'
        );

        self::assertFalse($route->getHasParameters());
        self::assertSame(['health'], $route->getFormatedUri());
    }

    #[DataProvider('validParameterNames')]
    public function testAcceptsValidParameterNames(string $name): void
    {
        $route = new Route(
            HttpMethod::GET,
            "/users/{{$name}}",
            static fn (): string => 'ok'
        );

        self::assertTrue($route->getHasParameters());
    }

    public static function validParameterNames(): array
    {
        return [
            'letters' => ['name'],
            'underscore' => ['user_id'],
            'leading underscore' => ['_id'],
            'alphanumeric' => ['id123'],
        ];
    }

    #[DataProvider('invalidParameterNames')]
    public function testRejectsInvalidParameterNames(string $uri): void
    {
        $this->expectException(InvalidRouteParameterException::class);

        new Route(
            HttpMethod::GET,
            $uri,
            static fn (): string => 'ok'
        );
    }

    public static function invalidParameterNames(): array
    {
        return [
            'empty' => ['/users/{}'],
            'starts with number' => ['/users/{1id}'],
            'contains hyphen' => ['/users/{user-id}'],
            'missing opening brace' => ['/users/id}'],
            'missing closing brace' => ['/users/{id'],
            'nested braces' => ['/users/{{id}}'],
        ];
    }

    public function testRejectsDuplicateParameterNames(): void
    {
        $this->expectException(DuplicateParameterException::class);

        new Route(
            HttpMethod::GET,
            '/users/{id}/posts/{id}',
            static fn (): string => 'ok'
        );
    }

    public function testAllowsTheSameTextOutsideAParameter(): void
    {
        $route = new Route(
            HttpMethod::GET,
            '/users/{id}/posts',
            static fn (): string => 'ok'
        );

        self::assertSame(['users', '{id}', 'posts'], $route->getFormatedUri());
    }
}
