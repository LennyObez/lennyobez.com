<?php

declare(strict_types=1);

namespace App\Domain;

/**
 * A piece of gear shown on /explore/gear. `category` and `name` are untranslated literals; `description`
 * is the per-locale text with English fallback, null when no translation exists.
 */
final readonly class GearItem
{
    public function __construct(
        public string $category,
        public string $name,
        public ?string $description,
        public ?string $image,
    ) {}
}
