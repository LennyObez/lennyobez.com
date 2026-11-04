<?php

declare(strict_types=1);

namespace App\Repository\Pg;

use App\Domain\Project;
use App\Domain\ProjectFact;
use App\Domain\ProjectScreenshot;
use App\Repository\ProjectRepositoryInterface;
use Pulsar\Database\ConnectionManagerInterface;
use Pulsar\Database\Row;

/**
 * PostgreSQL implementation of {@see ProjectRepositoryInterface}. Project and client translations are
 * joined for the requested locale and English, then COALESCEd for the fallback; find() loads the related
 * collections in follow-up queries.
 */
final readonly class PgProjectRepository implements ProjectRepositoryInterface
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
                p.slug AS slug,
                COALESCE(t.title, te.title) AS title,
                COALESCE(t.excerpt, te.excerpt) AS excerpt,
                c.name AS client,
                p.role AS role,
                p.year AS year,
                p.url AS url,
                p.repo_url AS repo_url,
                p.image AS image,
                p.image_alt AS image_alt,
                c.logo_image AS client_logo,
                p.tags AS tags,
                p.is_featured AS is_featured,
                p.updated_at AS updated_at
            FROM projects p
            LEFT JOIN project_translations t  ON t.project_id = p.id AND t.locale = ?
            LEFT JOIN project_translations te ON te.project_id = p.id AND te.locale = 'en'
            LEFT JOIN clients c ON c.id = p.client_id
            WHERE p.status = 'published'
            ORDER BY p.sort, p.id
            SQL,
            [$locale],
        );

        return $result->map(static fn (Row $r): Project => self::listRow($r));
    }

    public function featured(string $locale): array
    {

        $result = $this->select(
            <<<'SQL'
            SELECT
                p.slug AS slug,
                COALESCE(t.title, te.title) AS title,
                COALESCE(t.excerpt, te.excerpt) AS excerpt,
                c.name AS client,
                p.role AS role,
                p.year AS year,
                p.url AS url,
                p.repo_url AS repo_url,
                p.image AS image,
                p.image_alt AS image_alt,
                c.logo_image AS client_logo,
                p.tags AS tags,
                p.is_featured AS is_featured,
                p.updated_at AS updated_at
            FROM projects p
            LEFT JOIN project_translations t  ON t.project_id = p.id AND t.locale = ?
            LEFT JOIN project_translations te ON te.project_id = p.id AND te.locale = 'en'
            LEFT JOIN clients c ON c.id = p.client_id
            WHERE p.status = 'published' AND p.is_featured = TRUE
            ORDER BY p.sort, p.id
            SQL,
            [$locale],
        );

        return $result->map(static fn (Row $r): Project => self::listRow($r));
    }

    public function byWorld(string $world, string $locale): array
    {

        $result = $this->select(
            <<<'SQL'
            SELECT
                p.slug AS slug,
                COALESCE(t.title, te.title) AS title,
                COALESCE(t.excerpt, te.excerpt) AS excerpt,
                c.name AS client,
                p.role AS role,
                p.year AS year,
                p.url AS url,
                p.repo_url AS repo_url,
                p.image AS image,
                p.image_alt AS image_alt,
                c.logo_image AS client_logo,
                p.tags AS tags,
                p.is_featured AS is_featured,
                p.updated_at AS updated_at
            FROM projects p
            LEFT JOIN project_translations t  ON t.project_id = p.id AND t.locale = ?
            LEFT JOIN project_translations te ON te.project_id = p.id AND te.locale = 'en'
            LEFT JOIN clients c ON c.id = p.client_id
            WHERE p.status = 'published' AND p.world = ?
            ORDER BY p.sort, p.id
            SQL,
            [$locale, $world],
        );

        return $result->map(static fn (Row $r): Project => self::listRow($r));
    }

    public function byClient(string $clientSlug, string $locale): array
    {

        $result = $this->select(
            <<<'SQL'
            SELECT
                p.slug AS slug,
                COALESCE(t.title, te.title) AS title,
                COALESCE(t.excerpt, te.excerpt) AS excerpt,
                c.name AS client,
                p.role AS role,
                p.year AS year,
                p.url AS url,
                p.repo_url AS repo_url,
                p.image AS image,
                p.image_alt AS image_alt,
                c.logo_image AS client_logo,
                p.tags AS tags,
                p.is_featured AS is_featured,
                p.updated_at AS updated_at
            FROM projects p
            LEFT JOIN project_translations t  ON t.project_id = p.id AND t.locale = ?
            LEFT JOIN project_translations te ON te.project_id = p.id AND te.locale = 'en'
            JOIN clients c ON c.id = p.client_id
            WHERE p.status = 'published' AND c.slug = ?
            ORDER BY p.sort, p.id
            SQL,
            [$locale, $clientSlug],
        );

        return $result->map(static fn (Row $r): Project => self::listRow($r));
    }

    public function find(string $slug, string $locale): ?Project
    {

        $row = $this->select(
            <<<'SQL'
            SELECT
                p.id AS id,
                p.slug AS slug,
                COALESCE(t.title, te.title) AS title,
                COALESCE(t.excerpt, te.excerpt) AS excerpt,
                COALESCE(t.body, te.body) AS body,
                c.name AS client,
                c.short_name AS client_short,
                c.logo_image AS client_logo,
                c.slug AS client_slug,
                p.role AS role,
                p.year AS year,
                p.url AS url,
                p.repo_url AS repo_url,
                p.image AS image,
                p.image_alt AS image_alt,
                p.is_featured AS is_featured,
                p.engagement_type AS engagement_type,
                p.engagement_role AS engagement_role,
                to_char(p.engagement_start, 'Mon YYYY') AS engagement_start,
                to_char(p.engagement_end, 'Mon YYYY') AS engagement_end,
                p.updated_at AS updated_at
            FROM projects p
            LEFT JOIN project_translations t  ON t.project_id = p.id AND t.locale = ?
            LEFT JOIN project_translations te ON te.project_id = p.id AND te.locale = 'en'
            LEFT JOIN clients c ON c.id = p.client_id
            WHERE p.slug = ? AND p.status = 'published'
            LIMIT 1
            SQL,
            [$locale, $slug],
        )->first();

        if ($row === null) {
            return null;
        }

        $id = $row->getInt('id');

        return new Project(
            slug: $row->getString('slug'),
            name: $row->getString('title'),
            excerpt: $row->getNullableString('excerpt'),
            body: $row->getNullableString('body'),
            client: $row->getNullableString('client'),
            role: $row->getNullableString('role'),
            year: $row->getNullableInt('year'),
            url: $row->getNullableString('url'),
            repoUrl: $row->getNullableString('repo_url'),
            image: $row->getNullableString('image'),
            imageAlt: $row->getNullableString('image_alt'),
            isFeatured: $row->getBool('is_featured'),
            technologies: $this->technologiesFor($id),
            screenshots: $this->screenshotsFor($id, $locale),
            engagementType: $row->getNullableString('engagement_type'),
            engagementRole: $row->getNullableString('engagement_role'),
            engagementStart: $row->getNullableString('engagement_start'),
            engagementEnd: $row->getNullableString('engagement_end'),
            clientShort: $row->getNullableString('client_short'),
            clientLogo: $row->getNullableString('client_logo'),
            clientSlug: $row->getNullableString('client_slug'),
            facts: $this->factsFor($id, $locale),
            press: $this->pressFor($id),
            updatedAt: $row->getNullableString('updated_at'),
        );
    }

    private static function listRow(Row $r): Project
    {
        return new Project(
            slug: $r->getString('slug'),
            name: $r->getString('title'),
            excerpt: $r->getNullableString('excerpt'),
            body: null,
            client: $r->getNullableString('client'),
            role: $r->getNullableString('role'),
            year: $r->getNullableInt('year'),
            url: $r->getNullableString('url'),
            repoUrl: $r->getNullableString('repo_url'),
            image: $r->getNullableString('image'),
            imageAlt: $r->getNullableString('image_alt'),
            clientLogo: $r->getNullableString('client_logo'),
            tags: $r->getNullableString('tags'),
            isFeatured: $r->getBool('is_featured'),
            updatedAt: $r->getNullableString('updated_at'),
        );
    }

    /**
     * @return list<string>
     */
    private function technologiesFor(int $projectId): array
    {
        $result = $this->select(
            <<<'SQL'
            SELECT tech.name AS name
            FROM project_technology pt
            JOIN technologies tech ON tech.id = pt.technology_id
            WHERE pt.project_id = ?
            ORDER BY pt.sort, tech.id
            SQL,
            [$projectId],
        );

        return $result->map(static fn (Row $r): string => $r->getString('name'));
    }

    /**
     * @return list<ProjectScreenshot>
     */
    private function screenshotsFor(int $projectId, string $locale): array
    {
        $result = $this->select(
            <<<'SQL'
            SELECT
                s.image AS image,
                COALESCE(t.alt, te.alt) AS alt
            FROM project_screenshots s
            LEFT JOIN project_screenshot_translations t  ON t.project_screenshot_id = s.id AND t.locale = ?
            LEFT JOIN project_screenshot_translations te ON te.project_screenshot_id = s.id AND te.locale = 'en'
            WHERE s.project_id = ?
            ORDER BY s.sort, s.id
            SQL,
            [$locale, $projectId],
        );

        return $result->map(static fn (Row $r): ProjectScreenshot => new ProjectScreenshot(
            image: $r->getString('image'),
            alt: $r->getNullableString('alt'),
        ));
    }

    /**
     * @return list<ProjectFact>
     */
    private function factsFor(int $projectId, string $locale): array
    {
        $result = $this->select(
            <<<'SQL'
            SELECT
                f.value AS value,
                COALESCE(t.label, te.label) AS label
            FROM project_facts f
            LEFT JOIN project_fact_translations t  ON t.fact_id = f.id AND t.locale = ?
            LEFT JOIN project_fact_translations te ON te.fact_id = f.id AND te.locale = 'en'
            WHERE f.project_id = ?
            ORDER BY f.sort, f.id
            SQL,
            [$locale, $projectId],
        );

        return $result->map(static fn (Row $r): ProjectFact => new ProjectFact(
            value: $r->getString('value'),
            label: $r->getString('label'),
        ));
    }

    /**
     * Language-agnostic press coverage (title/media/url identical across locales).
     *
     * @return list<array{title: string, media: string, url: string, date: ?string}>
     */
    private function pressFor(int $projectId): array
    {
        $result = $this->select(
            <<<'SQL'
            SELECT
                pr.title AS title,
                pr.media AS media,
                pr.url AS url,
                pr.published_date AS published_date
            FROM project_press pr
            WHERE pr.project_id = ?
            ORDER BY pr.sort, pr.id
            SQL,
            [$projectId],
        );

        return $result->map(static fn (Row $r): array => [
            'title' => $r->getString('title'),
            'media' => $r->getString('media'),
            'url' => $r->getString('url'),
            'date' => $r->getNullableString('published_date'),
        ]);
    }
}
