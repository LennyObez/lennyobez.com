<?php

declare(strict_types=1);

namespace App\Repository\Pg;

use App\Domain\Location;
use App\Repository\LocationRepositoryInterface;
use Pulsar\Database\ConnectionManagerInterface;
use Pulsar\Database\Row;

/**
 * PostgreSQL implementation of {@see LocationRepositoryInterface}. Translations are joined for the
 * requested locale and English, then COALESCEd for the fallback.
 */
final readonly class PgLocationRepository implements LocationRepositoryInterface
{
    use PositionalBindings;

    public function __construct(
        private ConnectionManagerInterface $connections,
    ) {}

    public function all(string $locale): array
    {

        $result = $this->select(
            <<<'SQL'
            SELECT
                l.slug AS slug,
                l.type AS type,
                COALESCE(t.name, te.name) AS name,
                COALESCE(t.description, te.description) AS description,
                l.region AS region,
                l.url AS url,
                l.image AS image,
                COALESCE(t.image_alt, te.image_alt) AS image_alt,
                l.latitude AS latitude,
                l.longitude AS longitude
            FROM locations l
            LEFT JOIN location_translations t  ON t.location_id = l.id AND t.locale = ?
            LEFT JOIN location_translations te ON te.location_id = l.id AND te.locale = 'en'
            WHERE l.status = 'published'
            ORDER BY l.sort, l.id
            SQL,
            [$locale],
        );

        return $result->map(static fn (Row $r): Location => new Location(
            slug: $r->getString('slug'),
            type: $r->getString('type'),
            name: $r->getString('name'),
            description: $r->getNullableString('description'),
            region: $r->getNullableString('region'),
            url: $r->getNullableString('url'),
            image: $r->getNullableString('image'),
            imageAlt: $r->getNullableString('image_alt'),
            latitude: $r->getNullableFloat('latitude'),
            longitude: $r->getNullableFloat('longitude'),
        ));
    }
}
