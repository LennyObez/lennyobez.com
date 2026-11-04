<?php

declare(strict_types=1);

namespace App\Domain;

/**
 * A photo inside a gallery, hydrated for one locale with English fallback.
 *
 * @see \App\Repository\GalleryRepositoryInterface
 */
final readonly class Photo
{
    public function __construct(
        public string $image,
        public ?string $aspectRatio,
        public ?string $exif,
        public ?string $category,
        public ?string $title,
        public ?string $alt,
    ) {}
}
