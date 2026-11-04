<?php

declare(strict_types=1);

namespace App\Domain;

/**
 * A client hydrated for one locale, with English fallback. The client page also shows the enterprise
 * number, the intermediary the work was carried out through and the engagement detail.
 *
 * @see \App\Repository\ClientRepositoryInterface
 */
final readonly class Client
{
    public function __construct(
        public string $slug,
        public string $name,
        public ?string $logoImage,
        public ?string $sector,
        public string $world = 'development',
        public bool $isFeatured = false,
        public ?string $enterpriseNumber = null,
        public ?string $intermediaryName = null,
        public ?string $intermediaryNumber = null,
        public ?string $intermediaryRole = null,
        public ?string $engagementRole = null,
        public ?string $engagementStart = null,
        public ?string $engagementEnd = null,
        public ?string $summary = null,
        public string $country = 'BE',
        public ?string $intermediaryLogo = null,
        /** Optional public website for the intermediary; null falls back to /clients. */
        public ?string $intermediaryUrl = null,
        /** Last content change; null until set. Drives the sitemap <lastmod>. */
        public ?string $updatedAt = null,
    ) {}
}
