<?php

namespace Firewwdev\Router\Tests;

use Firewwdev\Router\Pager\Page;
use PHPUnit\Framework\TestCase;

final class PagerBufferTest extends TestCase
{
    public function testGetHtmlPreservesExistingOutputBuffer(): void
    {
        $externalLevel = ob_get_level();
        ob_start();

        try {
            $page = new Page(
                '/test-buffer',
                __DIR__ . '/fixtures/page.html'
            );

            self::assertSame(
                "<h1>Page fixture</h1>\n",
                $page->getHtml()
            );
            self::assertSame($externalLevel + 1, ob_get_level());
            self::assertSame('', ob_get_contents());
        } finally {
            while(ob_get_level() > $externalLevel){
                ob_end_clean();
            }
        }
    }
}
