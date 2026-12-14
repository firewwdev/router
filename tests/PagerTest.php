<?php

namespace Firewwdev\Router\Tests;

use PHPUnit\Framework\TestCase;

final class PagerTest extends TestCase
{
    public function testDispatchRendersRegisteredHtmlPageWithoutPagerInstance(): void
    {
        $code = <<<'PHP'
require $argv[1];

$_SERVER['REQUEST_METHOD'] = 'GET';
$_SERVER['REQUEST_URI'] = '/test-static-page';

Firewwdev\Router\Pager::page(
    '/test-static-page',
    $argv[2]
);

Firewwdev\Router\Dispatcher::dispatch();
PHP;

        $process = proc_open(
            [
                PHP_BINARY,
                '-d',
                'display_errors=0',
                '-r',
                $code,
                dirname(__DIR__) . DIRECTORY_SEPARATOR . 'vendor/autoload.php',
                __DIR__ . DIRECTORY_SEPARATOR . 'fixtures/page.html',
            ],
            [
                0 => ['pipe', 'r'],
                1 => ['pipe', 'w'],
                2 => ['pipe', 'w'],
            ],
            $pipes,
            dirname(__DIR__)
        );

        self::assertIsResource($process);

        fclose($pipes[0]);
        $output = stream_get_contents($pipes[1]);
        $errorOutput = stream_get_contents($pipes[2]);
        fclose($pipes[1]);
        fclose($pipes[2]);

        $exitCode = proc_close($process);
        $normalizedOutput = str_replace(["\r\n", "\r"], "\n", $output);

        self::assertSame(0, $exitCode, $errorOutput);
        self::assertSame("<h1>Page fixture</h1>\n", $normalizedOutput);
    }
}
