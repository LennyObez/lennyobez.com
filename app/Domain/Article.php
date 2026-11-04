<?php

declare(strict_types=1);

namespace App\Domain;

/**
 * An article hydrated for one locale, with English fallback. `date` is the machine-readable ISO date for
 * `<time datetime>` and sitemaps, `dateLabel` its localized form; `tldr` is an optional plain-language
 * summary (a WCAG 3.1.5 reading-level aid) for which the template falls back to `excerpt`.
 *
 * @see \App\Repository\ArticleRepositoryInterface
 */
final readonly class Article
{
    public function __construct(
        public string $slug,
        public string $world,
        public ?string $category,
        public string $title,
        public ?string $excerpt,
        public ?string $body,
        public ?string $thumbImage,
        public ?string $thumbAlt,
        public ?int $readMinutes,
        public ?string $publishedAt,
        public ?string $date,
        public bool $isFeatured,
        public ?string $metaTitle,
        public ?string $metaDescription,
        public ?string $projectSlug = null,
        public ?string $projectTitle = null,
        public ?string $clientName = null,
        public ?string $seriesSlug = null,
        public ?string $seriesName = null,
        public ?string $tldr = null,
        public ?string $dateLabel = null,
    ) {}
}
