<?php

declare(strict_types=1);

namespace App\Repository\Pg;

use App\Domain\Gallery;
use App\Domain\Photo;
use App\Repository\GalleryRepositoryInterface;
use Pulsar\Database\ConnectionManagerInterface;
use Pulsar\Database\Row;

/**
 * PostgreSQL implementation of {@see GalleryRepositoryInterface}. Translations are joined for the requested
 * locale and English, then COALESCEd for the fallback; photos are eager-loaded for the detail reads.
 */
final readonly class PgGalleryRepository implements GalleryRepositoryInterface
{
    use PositionalBindings;

    public function __construct(
        private ConnectionManagerInterface $connections,
    ) {}

    public function all(string $locale): array
    {

        return $this->galleryRows($locale, null);
    }

    public function allWithPhotos(string $locale): array
    {

        $galleries = $this->galleryRows($locale, null);

        $hydrated = [];
        foreach ($galleries as $gallery) {
            $hydrated[] = new Gallery(
                slug: $gallery->slug,
                category: $gallery->category,
                title: $gallery->title,
                subtitle: $gallery->subtitle,
                coverImage: $gallery->coverImage,
                isFeatured: $gallery->isFeatured,
                photos: $this->photosFor($gallery->slug, $locale),
            );
        }

        return $hydrated;
    }

    public function find(string $slug, string $locale): ?Gallery
    {

        $galleries = $this->galleryRows($locale, $slug);
        $gallery = $galleries[0] ?? null;

        if ($gallery === null) {
            return null;
        }

        return new Gallery(
            slug: $gallery->slug,
            category: $gallery->category,
            title: $gallery->title,
            subtitle: $gallery->subtitle,
            coverImage: $gallery->coverImage,
            isFeatured: $gallery->isFeatured,
            photos: $this->photosFor($gallery->slug, $locale),
        );
    }

    public function byClient(string $clientSlug, string $locale): array
    {

        $result = $this->select(
            <<<'SQL'
            SELECT
                g.slug AS slug,
                g.category AS category,
                COALESCE(t.title, te.title) AS title,
                COALESCE(t.subtitle, te.subtitle) AS subtitle,
                g.cover_image AS cover_image,
                g.is_featured AS is_featured
            FROM galleries g
            JOIN clients c ON c.id = g.client_id
            LEFT JOIN gallery_translations t  ON t.gallery_id = g.id AND t.locale = ?
            LEFT JOIN gallery_translations te ON te.gallery_id = g.id AND te.locale = 'en'
            WHERE c.slug = ? AND g.status = 'published'
            ORDER BY g.sort, g.id
            SQL,
            [$locale, $clientSlug],
        );

        return $result->map(static fn (Row $r): Gallery => new Gallery(
            slug: $r->getString('slug'),
            category: $r->getString('category'),
            title: $r->getString('title'),
            subtitle: $r->getNullableString('subtitle'),
            coverImage: $r->getNullableString('cover_image'),
            isFeatured: $r->getBool('is_featured'),
        ));
    }

    /**
     * Fetch published galleries (no photos). When $slug is given, restrict to
     * that single gallery.
     *
     * @return list<Gallery>
     */
    private function galleryRows(string $locale, ?string $slug): array
    {
        if ($slug !== null) {
            $result = $this->select(
                <<<'SQL'
                SELECT
                    g.slug AS slug,
                    g.category AS category,
                    COALESCE(t.title, te.title) AS title,
                    COALESCE(t.subtitle, te.subtitle) AS subtitle,
                    g.cover_image AS cover_image,
                    g.is_featured AS is_featured
                FROM galleries g
                LEFT JOIN gallery_translations t  ON t.gallery_id = g.id AND t.locale = ?
                LEFT JOIN gallery_translations te ON te.gallery_id = g.id AND te.locale = 'en'
                WHERE g.slug = ? AND g.status = 'published'
                ORDER BY g.sort, g.id
                SQL,
                [$locale, $slug],
            );
        } else {
            $result = $this->select(
                <<<'SQL'
                SELECT
                    g.slug AS slug,
                    g.category AS category,
                    COALESCE(t.title, te.title) AS title,
                    COALESCE(t.subtitle, te.subtitle) AS subtitle,
                    g.cover_image AS cover_image,
                    g.is_featured AS is_featured
                FROM galleries g
                LEFT JOIN gallery_translations t  ON t.gallery_id = g.id AND t.locale = ?
                LEFT JOIN gallery_translations te ON te.gallery_id = g.id AND te.locale = 'en'
                WHERE g.status = 'published'
                ORDER BY g.sort, g.id
                SQL,
                [$locale],
            );
        }

        return $result->map(static fn (Row $r): Gallery => new Gallery(
            slug: $r->getString('slug'),
            category: $r->getString('category'),
            title: $r->getString('title'),
            subtitle: $r->getNullableString('subtitle'),
            coverImage: $r->getNullableString('cover_image'),
            isFeatured: $r->getBool('is_featured'),
        ));
    }

    /**
     * @return list<Photo>
     */
    private function photosFor(string $gallerySlug, string $locale): array
    {
        $result = $this->select(
            <<<'SQL'
            SELECT
                p.image AS image,
                p.aspect_ratio AS aspect_ratio,
                p.exif AS exif,
                p.category AS category,
                COALESCE(t.title, te.title) AS title,
                COALESCE(t.alt, te.alt) AS alt
            FROM photos p
            JOIN galleries g ON g.id = p.gallery_id
            LEFT JOIN photo_translations t  ON t.photo_id = p.id AND t.locale = ?
            LEFT JOIN photo_translations te ON te.photo_id = p.id AND te.locale = 'en'
            WHERE g.slug = ? AND p.status = 'published'
            ORDER BY p.sort, p.id
            SQL,
            [$locale, $gallerySlug],
        );

        return $result->map(static fn (Row $r): Photo => new Photo(
            image: $r->getString('image'),
            aspectRatio: $r->getNullableString('aspect_ratio'),
            exif: $r->getNullableString('exif'),
            category: $r->getNullableString('category'),
            title: $r->getNullableString('title'),
            alt: $r->getNullableString('alt'),
        ));
    }
}
