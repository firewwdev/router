<?php

namespace Firewwdev\Router\Tests;

use Firewwdev\Router\Dispatcher;
use Firewwdev\Router\Pager;
use PHPUnit\Framework\TestCase;

final class PagerTest extends TestCase
{
    private array $originalServer;

    protected function setUp(): void
    {
        parent::setUp();

        $this->originalServer = $_SERVER;
        $_SERVER['REQUEST_METHOD'] = 'GET';
        $_SERVER['REQUEST_URI'] = '/test-static-page';
    }

    protected function tearDown(): void
    {
        $_SERVER = $this->originalServer;

        parent::tearDown();
    }

    public function testDispatchRendersRegisteredHtmlPageWithoutPagerInstance(): void
    {
        Pager::page('/test-static-page', __DIR__ . '/fixtures/page.html');

        ob_start();
        Dispatcher::dispatch();
        $output = ob_get_clean();

        $normalizedOutput = str_replace(["\r\n", "\r"], "\n", $output);

        self::assertSame("<h1>Page fixture</h1>\n", $normalizedOutput);
    }
}
