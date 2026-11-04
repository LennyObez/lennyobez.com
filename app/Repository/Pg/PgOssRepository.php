<?php

declare(strict_types=1);

namespace App\Repository\Pg;

use App\Domain\OssContribution;
use App\Domain\OssProject;
use App\Repository\OssRepositoryInterface;
use Pulsar\Database\ConnectionManagerInterface;
use Pulsar\Database\Row;

/**
 * PostgreSQL implementation of {@see OssRepositoryInterface}. Translations are joined for the requested
 * locale and English, then COALESCEd for the fallback.
 */
final readonly class PgOssRepository implements OssRepositoryInterface
{
    use PositionalBindings;

    public function __construct(
        private ConnectionManagerInterface $connections,
    ) {}

    public function ownProjects(string $locale): array
    {

        $result = $this->select(
            <<<'SQL'
            SELECT
                o.slug AS slug,
                o.name AS name,
                o.url AS url,
                o.language AS language,
                o.stars AS stars,
                COALESCE(t.description, te.description) AS description,
                o.is_featured AS is_featured
            FROM oss_projects o
            LEFT JOIN oss_project_translations t  ON t.oss_project_id = o.id AND t.locale = ?
            LEFT JOIN oss_project_translations te ON te.oss_project_id = o.id AND te.locale = 'en'
            WHERE o.status = 'published'
            ORDER BY o.sort, o.id
            SQL,
            [$locale],
        );

        return $result->map(static fn (Row $r): OssProject => new OssProject(
            slug: $r->getString('slug'),
            name: $r->getString('name'),
            url: $r->getNullableString('url'),
            language: $r->getNullableString('language'),
            stars: $r->getNullableInt('stars'),
            description: $r->getNullableString('description'),
            isFeatured: $r->getBool('is_featured'),
        ));
    }

    public function contributions(string $locale): array
    {

        $result = $this->select(
            <<<'SQL'
            SELECT
                c.project_name AS project,
                c.url AS url,
                c.type AS type,
                COALESCE(t.description, te.description) AS description
            FROM oss_contributions c
            LEFT JOIN oss_contribution_translations t  ON t.oss_contribution_id = c.id AND t.locale = ?
            LEFT JOIN oss_contribution_translations te ON te.oss_contribution_id = c.id AND te.locale = 'en'
            WHERE c.status = 'published'
            ORDER BY c.sort, c.id
            SQL,
            [$locale],
        );

        return $result->map(static fn (Row $r): OssContribution => new OssContribution(
            project: $r->getString('project'),
            url: $r->getNullableString('url'),
            type: $r->getNullableString('type'),
            description: $r->getNullableString('description'),
        ));
    }
}
