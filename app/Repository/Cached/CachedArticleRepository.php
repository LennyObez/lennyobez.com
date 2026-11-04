<?php

declare(strict_types=1);

namespace App\Repository\Cached;

use App\Cache\ContentCache;
use App\Cache\ContentCacheKeys;
use App\Domain\Article;
use App\Repository\ArticleRepositoryInterface;
use Override;

use function array_values;
use function array_unique;

/**
 * Caching decorator for {@see ArticleRepositoryInterface}, substituted at binding time so the database
 * implementation stays cache-ignorant and callers change nothing. Articles are the most read content and
 * change less often than projects, so the one-hour TTL of {@see CachedProjectRepository} is conservative.
 */
final readonly class CachedArticleRepository implements ArticleRepositoryInterface
{
    /** One hour; see {@see CachedProjectRepository} for the justification. */
    private const int TTL = 3600;

    public function __construct(
        private ArticleRepositoryInterface $inner,
        private ContentCache $cache,
    ) {}

    #[Override]
    public function all(string $locale): array
    {
        return $this->cache->list(
            key: ContentCacheKeys::articlesAll($locale),
            tags: [ContentCacheKeys::TAG_ALL_ARTICLES],
            class: Article::class,
            ttl: self::TTL,
            compute: fn (): array => $this->inner->all($locale),
        );
    }

    #[Override]
    public function byWorld(string $world, string $locale): array
    {
        return $this->cache->list(
            key: ContentCacheKeys::articlesByWorld($world, $locale),
            tags: [ContentCacheKeys::TAG_ALL_ARTICLES],
            class: Article::class,
            ttl: self::TTL,
            compute: fn (): array => $this->inner->byWorld($world, $locale),
        );
    }

    #[Override]
    public function personal(string $locale): array
    {
        return $this->cache->list(
            key: ContentCacheKeys::articlesPersonal($locale),
            tags: [ContentCacheKeys::TAG_ALL_ARTICLES],
            class: Article::class,
            ttl: self::TTL,
            compute: fn (): array => $this->inner->personal($locale),
        );
    }

    /**
     * Tagged with the project's slug as well: this list is a property of the
     * project it hangs off, so re-seeding that project must drop it too.
     */
    #[Override]
    public function byProject(string $projectSlug, string $locale): array
    {
        return $this->cache->list(
            key: ContentCacheKeys::articlesByProject($projectSlug, $locale),
            tags: [ContentCacheKeys::TAG_ALL_ARTICLES, ContentCacheKeys::projectTag($projectSlug)],
            class: Article::class,
            ttl: self::TTL,
            compute: fn (): array => $this->inner->byProject($projectSlug, $locale),
        );
    }

    /**
     * One article can own several entries (base slug and locale slug). Each is tagged with both the
     * requested and the canonical slug, so purging the canonical tag also drops the alias entries
     * instead of leaving them stale until the TTL.
     */
    #[Override]
    public function find(string $slug, string $locale): ?Article
    {
        return $this->cache->object(
            key: ContentCacheKeys::article($slug, $locale),
            class: Article::class,
            ttl: self::TTL,
            compute: fn (): ?Article => $this->inner->find($slug, $locale),
            tags: static fn (Article $article): array => array_values(array_unique([
                ContentCacheKeys::TAG_ALL_ARTICLES,
                ContentCacheKeys::articleTag($slug),
                ContentCacheKeys::articleTag($article->slug),
            ])),
        );
    }

    /**
     * Runs on every article page in every locale; the result is locale-agnostic, so all locales share
     * one entry (see {@see ContentCacheKeys::articleLocaleSlugs}).
     */
    #[Override]
    public function localeSlugs(string $slug): array
    {
        return $this->cache->map(
            key: ContentCacheKeys::articleLocaleSlugs($slug),
            tags: [ContentCacheKeys::TAG_ALL_ARTICLES, ContentCacheKeys::articleTag($slug)],
            ttl: self::TTL,
            compute: fn (): array => $this->inner->localeSlugs($slug),
        );
    }
}
