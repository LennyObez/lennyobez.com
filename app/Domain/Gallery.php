<?php

declare(strict_types=1);

namespace App\Domain;

/**
 * A photography gallery (set), hydrated for a single locale (title/subtitle
 * resolved with English fallback). The galleries template reads
 * `$gallery->title`, `$gallery->subtitle` and iterates `$gallery->photos`.
 *
 * @see \App\Repository\GalleryRepositoryInterface
 */
final readonly class Gallery
{
    /**
     * @param list<Photo> $photos Ordered photos in this gallery.
     */
    public function __construct(
        public string $slug,
        public string $category,
        public string $title,
        public ?string $subtitle,
        public ?string $coverImage,
        public bool $isFeatured,
        public array $photos = [],
    ) {}
}
