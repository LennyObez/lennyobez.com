<?php

declare(strict_types=1);

namespace App\Repository\Cached;

use App\Cache\ContentCache;
use App\Cache\ContentCacheKeys;
use App\Domain\Project;
use App\Repository\ProjectRepositoryInterface;
use Override;

/**
 * Caching decorator for {@see ProjectRepositoryInterface}, substituted at binding time so the database
 * implementation stays cache-ignorant and callers change nothing. Worth it because find() alone fans out
 * into five queries, and project pages render a list and a detail in one request.
 */
final readonly class CachedProjectRepository implements ProjectRepositoryInterface
{
    /**
     * One hour: with no publish-time invalidation hook, the TTL bounds staleness after a reseed (per-slug
     * tags cut it to zero), while on a low-traffic site a shorter TTL would expire entries before a second
     * visitor arrived; an hour keeps them warm across a browsing session and a crawler's pass.
     */
    private const int TTL = 3600;

    public function __construct(
        private ProjectRepositoryInterface $inner,
        private ContentCache $cache,
    ) {}

    #[Override]
    public function all(string $locale): array
    {
        return $this->cache->list(
            key: ContentCacheKeys::projectsAll($locale),
            tags: [ContentCacheKeys::TAG_ALL_PROJECTS],
            class: Project::class,
            ttl: self::TTL,
            compute: fn (): array => $this->inner->all($locale),
        );
    }

    #[Override]
    public function featured(string $locale): array
    {
        return $this->cache->list(
            key: ContentCacheKeys::projectsFeatured($locale),
            tags: [ContentCacheKeys::TAG_ALL_PROJECTS],
            class: Project::class,
            ttl: self::TTL,
            compute: fn (): array => $this->inner->featured($locale),
        );
    }

    #[Override]
    public function byWorld(string $world, string $locale): array
    {
        return $this->cache->list(
            key: ContentCacheKeys::projectsByWorld($world, $locale),
            tags: [ContentCacheKeys::TAG_ALL_PROJECTS],
            class: Project::class,
            ttl: self::TTL,
            compute: fn (): array => $this->inner->byWorld($world, $locale),
        );
    }

    #[Override]
    public function byClient(string $clientSlug, string $locale): array
    {
        return $this->cache->list(
            key: ContentCacheKeys::projectsByClient($clientSlug, $locale),
            tags: [ContentCacheKeys::TAG_ALL_PROJECTS],
            class: Project::class,
            ttl: self::TTL,
            compute: fn (): array => $this->inner->byClient($clientSlug, $locale),
        );
    }

    /**
     * The per-slug tag is attached alongside the coarse one so a single project
     * can be invalidated across all four locales without flushing every list.
     */
    #[Override]
    public function find(string $slug, string $locale): ?Project
    {
        return $this->cache->object(
            key: ContentCacheKeys::project($slug, $locale),
            class: Project::class,
            ttl: self::TTL,
            compute: fn (): ?Project => $this->inner->find($slug, $locale),
            tags: static fn (Project $project): array => [
                ContentCacheKeys::TAG_ALL_PROJECTS,
                ContentCacheKeys::projectTag($project->slug),
            ],
        );
    }
}
