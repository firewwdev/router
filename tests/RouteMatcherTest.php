<?php

namespace Firewwdev\Router\Tests;

use Firewwdev\Router\Enums\HttpMethod;
use Firewwdev\Router\Exceptions\MethodNotAllowedException;
use Firewwdev\Router\Router\Route;
use Firewwdev\Router\Router\RouteMatcher;
use PHPUnit\Framework\TestCase;

final class RouteMatcherTest
    extends TestCase
{
    private array $originalServer;

    protected function setUp(): void
    {
        parent::setUp();

        $this->originalServer = $_SERVER;
        $_SERVER['REQUEST_METHOD'] = 'GET';
    }

    protected function tearDown(): void
    {
        $_SERVER = $this->originalServer;

        parent::tearDown();
    }

    public function testParametersFromFailedRouteCandidateDoNotLeakIntoMatchedRoute(): void
    {
        $_SERVER['REQUEST_URI'] = '/42/target/99';

        $failedCandidate = new Route(
            HttpMethod::GET,
            '/{id}/different/{otherId}',
            static fn (): string => ''
        );
        $matchedRoute = new Route(
            HttpMethod::GET,
            '/{userId}/target/{postId}',
            static fn (): string => ''
        );

        $result = (new RouteMatcher())->matcher([$failedCandidate, $matchedRoute]);

        self::assertNotNull($result);
        self::assertSame($matchedRoute, $result['route']);
        self::assertSame(
            ['userId' => '42', 'postId' => '99'],
            $result['parameters']
        );
    }

    public function testMatchedRouteKeepsAllCapturedParameters(): void
    {
        $_SERVER['REQUEST_URI'] = '/users/42/posts/99';

        $route = new Route(
            HttpMethod::GET,
            '/users/{userId}/posts/{postId}',
            static fn (): string => ''
        );

        $result = (new RouteMatcher())->matcher([$route]);

        self::assertNotNull($result);
        self::assertSame(
            ['userId' => '42', 'postId' => '99'],
            $result['parameters']
        );
    }

    public function testMatchesStaticRouteWhenRequestHasQueryString(): void
    {
        $_SERVER['REQUEST_URI'] = '/search?q=router';

        $route = new Route(
            HttpMethod::GET,
            '/search',
            static fn (): string => ''
        );

        $result = (new RouteMatcher())->matcher([$route]);

        self::assertNotNull($result);
        self::assertSame($route, $result['route']);
        self::assertSame([], $result['parameters']);
    }

    public function testThrowsWhenRequestMethodDoesNotMatch(): void
    {
        $_SERVER['REQUEST_METHOD'] = 'POST';
        $_SERVER['REQUEST_URI'] = '/search';

        $route = new Route(
            HttpMethod::GET,
            '/search',
            static fn (): string => ''
        );

        $this->expectException(MethodNotAllowedException::class);
        (new RouteMatcher())->matcher([$route]);
    }

    public function testReturnsNullWhenRequestPathDoesNotMatch(): void
    {
        $_SERVER['REQUEST_URI'] = '/missing';

        $route = new Route(
            HttpMethod::GET,
            '/search',
            static fn (): string => ''
        );

        self::assertNull((new RouteMatcher())->matcher([$route]));
    }
}