<?php

declare(strict_types=1);

namespace App\Tests\Http;

use App\Support\CompetitorCatalog;
use App\Tests\Support\KernelFactory;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\ResponseInterface;
use Pulsar\Http\Message\ServerRequest;

/** Without their private entries the comparison pages leave no page, no link and no card behind. */
final class ComparisonPagesTest extends TestCase
{
    public function testAnEmptyCatalogExposesNothing(): void
    {
        self::assertSame(404, $this->get(null, '/development/alternatives/alternative-to-example-studio')->getStatusCode());
        self::assertSame(404, $this->get(null, '/media/competitors/competitor_example-studio.en.png')->getStatusCode());

        $sitemap = $this->get(null, '/sitemap');
        self::assertSame(200, $sitemap->getStatusCode());
        self::assertStringNotContainsString('/alternatives/', (string) $sitemap->getBody());
    }

    public function testAnEntryIsListedInTheHtmlSitemap(): void
    {
        $catalog = CompetitorCatalog::fromArray(['example-studio' => [
            'slugs' => ['en' => 'alternative-to-example-studio'],
            'name' => 'Example Studio',
            'form' => 'agency',
            'place' => 'Example City',
            'common' => 'common_p3',
            'cells' => array_fill(0, 7, ['kind' => 'nc', 'v' => 'nc_pricing']),
            'sources' => [['label' => 'example.org', 'url' => 'https://example.org/']],
        ]], sys_get_temp_dir());

        $body = (string) $this->get($catalog, '/sitemap')->getBody();

        self::assertStringContainsString('href="/development/alternatives/alternative-to-example-studio"', $body);
    }

    private function get(?CompetitorCatalog $catalog, string $path): ResponseInterface
    {
        $kernel = KernelFactory::boot();
        $kernel->container()->instance(CompetitorCatalog::class, $catalog ?? CompetitorCatalog::fromArray([], sys_get_temp_dir()));

        return $kernel->handle(new ServerRequest('GET', 'https://lennyobez.com' . $path, ['Host' => ['lennyobez.com']], serverParams: ['REMOTE_ADDR' => '203.0.113.7', 'HTTPS' => 'on']));
    }
}
