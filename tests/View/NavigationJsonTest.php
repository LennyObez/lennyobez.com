<?php

declare(strict_types=1);

namespace App\Tests\View;

use App\Tests\Support\KernelFactory;
use App\View\Navigation;
use Dom\HTMLDocument;
use JsonException;
use PHPUnit\Framework\TestCase;

/** The nav JSON is printed raw inside <script id="site-nav">: no label may end that element or fail silently. */
final class NavigationJsonTest extends TestCase
{
    public function testAClosingScriptTagInALabelStaysInsideTheDataIsland(): void
    {
        $navigation = KernelFactory::boot()->container()->get(Navigation::class);
        $nav = $navigation->build('en');
        $nav['labels']['placeholder'] = '</script><script>alert(1)</script><!--';

        // Same markup as the layouts, parsed by an HTML5 tokenizer rather than searched as text.
        $document = HTMLDocument::createFromString(
            '<!DOCTYPE html><html><head><script type="application/json" id="site-nav">'
            . $navigation->json($nav)
            . '</script></head><body></body></html>',
            LIBXML_NOERROR,
        );

        self::assertSame(1, $document->getElementsByTagName('script')->length);
        $island = $document->getElementById('site-nav');
        self::assertNotNull($island);
        self::assertSame($nav, json_decode((string) $island->textContent, true, 512, JSON_THROW_ON_ERROR));
    }

    public function testAnUnencodableLabelThrowsInsteadOfPrintingNothing(): void
    {
        $navigation = KernelFactory::boot()->container()->get(Navigation::class);
        $nav = $navigation->build('en');
        $nav['labels']['placeholder'] = "\xC3\x28";

        $this->expectException(JsonException::class);

        $navigation->json($nav);
    }
}
