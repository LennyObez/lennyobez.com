<?php

declare(strict_types=1);

namespace App\Tests\Cache;

use App\Cache\ContentCache;
use PHPUnit\Framework\TestCase;

/** The content pool is shared by every release on the server: each release must read and write only its own keys. */
final class ContentCacheNamespaceTest extends TestCase
{
    private string $dir;

    protected function setUp(): void
    {
        $this->dir = sys_get_temp_dir() . '/content-cache-ns-' . bin2hex(random_bytes(6));
        mkdir($this->dir);
    }

    protected function tearDown(): void
    {
        if (is_file($this->dir . '/RELEASE')) {
            unlink($this->dir . '/RELEASE');
        }
        rmdir($this->dir);
    }

    public function testOutsideABuiltReleaseTheNamespaceIsDev(): void
    {
        self::assertSame('dev.', ContentCache::releaseNamespace($this->dir));
    }

    public function testTwoReleasesNeverShareANamespace(): void
    {
        file_put_contents($this->dir . '/RELEASE', "id=v2026.11.04\ncommit=aaa\n");
        $first = ContentCache::releaseNamespace($this->dir);
        file_put_contents($this->dir . '/RELEASE', "id=v2026.11.05\ncommit=bbb\n");
        $second = ContentCache::releaseNamespace($this->dir);

        self::assertMatchesRegularExpression('/^r[0-9a-f]{12}\.$/', $first);
        self::assertNotSame($first, $second);
    }

    /** The wiring in routes/web.php must hand the running release's namespace to the content cache. */
    public function testTheWiredContentCacheUsesTheReleaseNamespace(): void
    {
        $repository = \App\Tests\Support\KernelFactory::boot()->container()->get(\App\Repository\ProjectRepositoryInterface::class);
        self::assertInstanceOf(\App\Repository\Cached\CachedProjectRepository::class, $repository);
        $cache = (new \ReflectionProperty($repository, 'cache'))->getValue($repository);
        self::assertInstanceOf(ContentCache::class, $cache);

        self::assertSame(
            ContentCache::releaseNamespace(dirname(__DIR__, 2)),
            (new \ReflectionProperty($cache, 'namespace'))->getValue($cache),
        );
    }
}
