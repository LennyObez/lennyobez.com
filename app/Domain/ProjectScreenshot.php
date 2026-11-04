<?php

declare(strict_types=1);

namespace App\Domain;

/**
 * A single localized project screenshot (image + alt text), shown in the
 * project-detail gallery. Translations resolved with English fallback.
 *
 * @see \App\Repository\ProjectRepositoryInterface::find()
 */
final readonly class ProjectScreenshot
{
    public function __construct(
        public string $image,
        public ?string $alt,
    ) {}
}
