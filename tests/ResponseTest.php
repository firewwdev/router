<?php

namespace Firewwdev\Router\Tests;

use Firewwdev\Router\Http\Response;
use JsonException;
use PHPUnit\Framework\TestCase;
use ReflectionProperty;

final class ResponseTest extends TestCase
{
    public function testJsonResponseUsesDefaultStatusAndHeader(): void
    {
        $response = Response::json(['status' => 'ok']);

        self::assertSame(200, $this->getPrivateProperty($response, 'status_code'));
        self::assertSame(
            ['Content-Type' => 'application/json; charset=utf-8'],
            $this->getPrivateProperty($response, 'headers')
        );
        self::assertSame('{"status":"ok"}', $this->getPrivateProperty($response, 'body'));
    }

    public function testJsonResponseUsesCustomStatus(): void
    {
        $response = Response::json(['created' => true], 201);

        self::assertSame(201, $this->getPrivateProperty($response, 'status_code'));
        self::assertSame('{"created":true}', $this->getPrivateProperty($response, 'body'));
    }

    public function testJsonResponseThrowsForUnsupportedValue(): void
    {
        $this->expectException(JsonException::class);

        Response::json(['value' => INF]);
    }

    private function getPrivateProperty(Response $response, string $property): mixed
    {
        $reflectionProperty = new ReflectionProperty(Response::class, $property);

        return $reflectionProperty->getValue($response);
    }
}
