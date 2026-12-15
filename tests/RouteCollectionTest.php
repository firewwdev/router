<?php

namespace Firewwdev\Router\Tests;

use Firewwdev\Router\Enums\HttpMethod;
use Firewwdev\Router\Exceptions\RouteCollisionException;
use Firewwdev\Router\Router\Route;
use Firewwdev\Router\Router\RouteCollection;
use PHPUnit\Framework\TestCase;

final class RouteCollectionTest extends TestCase
{
    public function testRejectsDuplicateRouteWithSameMethodAndUri(): void
    {
        $collection = new RouteCollection();
        $handler = static fn (): string => 'ok';

        $collection->registerRoute(
            new Route(HttpMethod::GET, '/users', $handler)
        );

        $this->expectException(RouteCollisionException::class);

        $collection->registerRoute(
            new Route(HttpMethod::GET, '/users', $handler)
        );
    }

    public function testAllowsSameUriForDifferentMethods(): void
    {
        $collection = new RouteCollection();
        $handler = static fn (): string => 'ok';

        $collection->registerRoute(
            new Route(HttpMethod::GET, '/users', $handler)
        );
        $collection->registerRoute(
            new Route(HttpMethod::POST, '/users', $handler)
        );

        self::assertCount(2, $collection->getRoutes());
    }
}
