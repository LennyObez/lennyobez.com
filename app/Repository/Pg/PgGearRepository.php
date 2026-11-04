<?php

declare(strict_types=1);

namespace App\Repository\Pg;

use App\Domain\GearItem;
use App\Repository\GearRepositoryInterface;
use Pulsar\Database\ConnectionManagerInterface;
use Pulsar\Database\Row;

/**
 * PostgreSQL implementation of {@see GearRepositoryInterface}. Translations are joined for the requested
 * locale and English, then COALESCEd for the fallback.
 */
final readonly class PgGearRepository implements GearRepositoryInterface
{
    use PositionalBindings;

    public function __construct(
        private ConnectionManagerInterface $connections,
    ) {}

    public function byCategory(string $category, string $locale): array
    {

        $result = $this->select(
            <<<'SQL'
            SELECT
                g.category AS category,
                g.name AS name,
                COALESCE(t.description, te.description) AS description,
                g.image AS image
            FROM gear_items g
            LEFT JOIN gear_item_translations t  ON t.gear_item_id = g.id AND t.locale = ?
            LEFT JOIN gear_item_translations te ON te.gear_item_id = g.id AND te.locale = 'en'
            WHERE g.category = ? AND g.status = 'published'
            ORDER BY g.sort, g.id
            SQL,
            [$locale, $category],
        );

        return $result->map(static fn (Row $r): GearItem => new GearItem(
            category: $r->getString('category'),
            name: $r->getString('name'),
            description: $r->getNullableString('description'),
            image: $r->getNullableString('image'),
        ));
    }
}
