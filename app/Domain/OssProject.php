<?php

declare(strict_types=1);

namespace App\Domain;

/**
 * An own open-source project, hydrated for a single locale (description
 * resolved with English fallback). Public properties match the open-source
 * template's `$project->...` accesses.
 *
 * @see \App\Repository\OssRepositoryInterface::ownProjects()
 */
final readonly class OssProject
{
    public function __construct(
        public string $slug,
        public string $name,
        public ?string $url,
        public ?string $language,
        public ?int $stars,
        public ?string $description,
        public bool $isFeatured,
    ) {}
}
