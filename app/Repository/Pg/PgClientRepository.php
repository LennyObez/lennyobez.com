<?php

declare(strict_types=1);

namespace App\Repository\Pg;

use App\Domain\Client;
use App\Repository\ClientRepositoryInterface;
use Pulsar\Database\ConnectionManagerInterface;
use Pulsar\Database\Row;

/**
 * PostgreSQL implementation of {@see ClientRepositoryInterface}. Translations are joined for the requested
 * locale and English, then COALESCEd for the fallback; the intermediary is joined for the client page.
 */
final readonly class PgClientRepository implements ClientRepositoryInterface
{
    use PositionalBindings;

    private const string SELECT = <<<'SQL'
        SELECT
            c.slug AS slug,
            c.name AS name,
            c.logo_image AS logo_image,
            COALESCE(t.sector, te.sector) AS sector,
            COALESCE(c.world, 'development') AS world,
            c.is_featured AS is_featured,
            c.enterprise_number AS enterprise_number,
            c.country AS country,
            i.name AS intermediary_name,
            i.enterprise_number AS intermediary_number,
            i.role AS intermediary_role,
            i.logo AS intermediary_logo,
            i.url AS intermediary_url,
            c.engagement_role AS engagement_role,
            c.engagement_start AS engagement_start,
            c.engagement_end AS engagement_end,
            COALESCE(t.summary, te.summary) AS summary,
            c.updated_at AS updated_at
        FROM clients c
        LEFT JOIN client_translations t  ON t.client_id = c.id AND t.locale = ?
        LEFT JOIN client_translations te ON te.client_id = c.id AND te.locale = 'en'
        LEFT JOIN intermediaries i       ON i.id = c.intermediary_id
        WHERE c.status = 'published'
        SQL;

    public function __construct(
        private ConnectionManagerInterface $connections,
    ) {}

    public function all(string $locale): array
    {
        $result = $this->select(self::SELECT . ' ORDER BY c.sort, c.id', [$locale]);
        return $result->map(static fn (Row $r): Client => self::map($r));
    }

    public function byWorld(string $world, string $locale): array
    {
        $result = $this->select(
            self::SELECT . ' AND (c.world = ? OR (c.world IS NULL AND ? = \'development\')) ORDER BY c.sort, c.id',
            [$locale, $world, $world],
        );
        return $result->map(static fn (Row $r): Client => self::map($r));
    }

    public function featured(string $world, string $locale): array
    {
        $result = $this->select(
            self::SELECT . ' AND c.is_featured = TRUE AND (c.world = ? OR (c.world IS NULL AND ? = \'development\')) ORDER BY c.sort, c.id',
            [$locale, $world, $world],
        );
        return $result->map(static fn (Row $r): Client => self::map($r));
    }

    public function find(string $slug, string $locale): ?Client
    {
        $result = $this->select(self::SELECT . ' AND c.slug = ? LIMIT 1', [$locale, $slug]);
        $rows = $result->map(static fn (Row $r): Client => self::map($r));

        return $rows[0] ?? null;
    }

    private static function map(Row $r): Client
    {
        return new Client(
            slug: $r->getString('slug'),
            name: $r->getString('name'),
            logoImage: $r->getNullableString('logo_image'),
            sector: $r->getNullableString('sector'),
            world: $r->getString('world'),
            isFeatured: $r->getBool('is_featured'),
            enterpriseNumber: $r->getNullableString('enterprise_number'),
            intermediaryName: $r->getNullableString('intermediary_name'),
            intermediaryNumber: $r->getNullableString('intermediary_number'),
            intermediaryRole: $r->getNullableString('intermediary_role'),
            engagementRole: $r->getNullableString('engagement_role'),
            engagementStart: $r->getNullableString('engagement_start'),
            engagementEnd: $r->getNullableString('engagement_end'),
            summary: $r->getNullableString('summary'),
            country: $r->getString('country'),
            intermediaryLogo: $r->getNullableString('intermediary_logo'),
            intermediaryUrl: $r->getNullableString('intermediary_url'),
            updatedAt: $r->getNullableString('updated_at'),
        );
    }
}
