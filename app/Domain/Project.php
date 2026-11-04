<?php

declare(strict_types=1);

namespace App\Domain;

/**
 * A development portfolio project, hydrated for a single locale (translations
 * already resolved with English fallback). Public properties match the field
 * accesses in the projects list and project-detail templates exactly.
 *
 * @see \App\Repository\ProjectRepositoryInterface
 */
final readonly class Project
{
    /**
     * @param list<string> $technologies Ordered tech-tag names (chips/badges).
     * @param list<ProjectScreenshot> $screenshots Detail-page screenshots.
     * @param list<ProjectFact> $facts Key/value case-study facts.
     * @param list<array{title: string, media: string, url: string, date: ?string}> $press
     *     Language-agnostic outbound press coverage (title/media/url identical
     *     across locales); ordered by sort. Empty for projects without coverage.
     */
    public function __construct(
        public string $slug,
        public string $name,
        public ?string $excerpt,
        public ?string $body,
        public ?string $client,
        public ?string $role,
        public ?int $year,
        public ?string $url,
        public ?string $repoUrl,
        public ?string $image,
        public ?string $imageAlt,
        public bool $isFeatured,
        public array $technologies = [],
        public array $screenshots = [],
        public ?string $engagementType = null,
        public ?string $engagementRole = null,
        public ?string $engagementStart = null,
        public ?string $engagementEnd = null,
        public ?string $clientShort = null,
        public ?string $clientLogo = null,
        /** Slug of the client page (clients.detail route); null when the client has none. */
        public ?string $clientSlug = null,
        /** Space-separated filter slugs (events/enterprise/government/opensource + stack) for the index pills. */
        public ?string $tags = null,
        public array $facts = [],
        /** Last content change; null until set. Drives the sitemap <lastmod>. */
        public ?string $updatedAt = null,
        public array $press = [],
    ) {}
}
