<?php

declare(strict_types=1);

namespace App\Domain;

/**
 * A contribution to someone else's open-source project, hydrated for one locale with English fallback.
 * The `project_name` column is exposed as `project`, the name the template reads.
 *
 * @see \App\Repository\OssRepositoryInterface::contributions()
 */
final readonly class OssContribution
{
    public function __construct(
        public string $project,
        public ?string $url,
        public ?string $type,
        public ?string $description,
    ) {}
}
