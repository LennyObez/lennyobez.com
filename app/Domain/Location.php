<?php

declare(strict_types=1);

namespace App\Domain;

/**
 * An explore location hydrated for one locale, with English fallback; latitude and longitude feed the
 * interactive map.
 *
 * @see \App\Repository\LocationRepositoryInterface::all()
 */
final readonly class Location
{
    public function __construct(
        public string $slug,
        public string $type,
        public string $name,
        public ?string $description,
        public ?string $region,
        public ?string $url,
        public ?string $image,
        public ?string $imageAlt,
        public ?float $latitude,
        public ?float $longitude,
    ) {}
}
