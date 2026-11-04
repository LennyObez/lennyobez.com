<?php

declare(strict_types=1);

namespace App\Repository;

use App\Domain\Gallery;

/**
 * Read access to photography galleries and their photos. Titles, subtitles
 * and photo captions resolve for the requested locale, falling back to
 * English.
 */
interface GalleryRepositoryInterface
{
    /**
     * Published galleries (without photos), ordered by sort then id.
     *
     * @return list<Gallery>
     */
    public function all(string $locale): array;

    /**
     * Published galleries with their published photos eager-loaded, ordered by
     * sort then id (photos ordered by sort then id within each gallery).
     *
     * @return list<Gallery>
     */
    public function allWithPhotos(string $locale): array;

    /**
     * A single published gallery by slug, with its published photos
     * eager-loaded. Null when not found.
     */
    public function find(string $slug, string $locale): ?Gallery;

    /**
     * Published galleries carried out for a single client (by client slug),
     * without photos, ordered by sort then id. For the client page.
     *
     * @return list<Gallery>
     */
    public function byClient(string $clientSlug, string $locale): array;
}
