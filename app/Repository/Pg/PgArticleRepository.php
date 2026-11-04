<?php

declare(strict_types=1);

namespace App\Repository\Pg;

use App\Domain\Article;
use App\Repository\ArticleRepositoryInterface;
use App\Support\Dates;
use Pulsar\Database\ConnectionManagerInterface;
use Pulsar\Database\Row;

/**
 * PostgreSQL implementation of {@see ArticleRepositoryInterface}. Translations are joined for the requested
 * locale and English, then COALESCEd for the fallback. `published_at` is exposed raw, as an ISO date and as
 * a localized label ({@see Dates::label}); null when unpublished.
 */
final readonly class PgArticleRepository implements ArticleRepositoryInterface
{
    use PositionalBindings;

    private const string SELECT = <<<'SQL'
        SELECT
            COALESCE(t.slug, a.slug) AS slug,
            a.world AS world,
            a.category AS category,
            COALESCE(t.title, te.title) AS title,
            COALESCE(t.excerpt, te.excerpt) AS excerpt,
            COALESCE(t.body, te.body) AS body,
            a.thumb_image AS thumb_image,
            a.thumb_alt AS thumb_alt,
            a.read_minutes AS read_minutes,
            to_char(a.published_at, 'YYYY-MM-DD"T"HH24:MI:SSOF') AS published_at,
            to_char(a.published_at, 'YYYY-MM-DD') AS date,
            a.is_featured AS is_featured,
            COALESCE(t.meta_title, te.meta_title) AS meta_title,
            COALESCE(t.meta_description, te.meta_description) AS meta_description
        FROM articles a
        LEFT JOIN article_translations t  ON t.article_id = a.id AND t.locale = ?
        LEFT JOIN article_translations te ON te.article_id = a.id AND te.locale = 'en'
        SQL;

    public function __construct(
        private ConnectionManagerInterface $connections,
    ) {}

    public function all(string $locale): array
    {

        $result = $this->select(
            self::SELECT . <<<'SQL'

            WHERE a.status = 'published'
            ORDER BY a.published_at DESC NULLS LAST, a.sort, a.id
            SQL,
            [$locale],
        );

        return $result->map(static fn (Row $r): Article => self::map($r, $locale));
    }

    public function byWorld(string $world, string $locale): array
    {

        $result = $this->select(
            self::SELECT . <<<'SQL'

            WHERE a.world = ? AND a.status = 'published'
            ORDER BY a.published_at DESC NULLS LAST, a.sort, a.id
            SQL,
            [$locale, $world],
        );

        return $result->map(static fn (Row $r): Article => self::map($r, $locale));
    }

    public function personal(string $locale): array
    {

        $result = $this->select(
            self::SELECT . <<<'SQL'

            WHERE a.world NOT IN ('development', 'photography', 'explore') AND a.status = 'published'
            ORDER BY a.published_at DESC NULLS LAST, a.sort, a.id
            SQL,
            [$locale],
        );

        return $result->map(static fn (Row $r): Article => self::map($r, $locale));
    }

    public function byProject(string $projectSlug, string $locale): array
    {

        $result = $this->select(
            self::SELECT . <<<'SQL'

            WHERE a.status = 'published' AND a.project_id = (SELECT id FROM projects WHERE slug = ?)
            ORDER BY a.published_at DESC NULLS LAST, a.sort, a.id
            SQL,
            [$locale, $projectSlug],
        );

        return $result->map(static fn (Row $r): Article => self::map($r, $locale));
    }

    public function find(string $slug, string $locale): ?Article
    {

        $row = $this->select(
            <<<'SQL'
            SELECT
                COALESCE(t.slug, a.slug) AS slug,
                a.world AS world,
                a.category AS category,
                COALESCE(t.title, te.title) AS title,
                COALESCE(t.excerpt, te.excerpt) AS excerpt,
                COALESCE(t.body, te.body) AS body,
                a.thumb_image AS thumb_image,
                a.thumb_alt AS thumb_alt,
                a.read_minutes AS read_minutes,
                to_char(a.published_at, 'YYYY-MM-DD"T"HH24:MI:SSOF') AS published_at,
                to_char(a.published_at, 'YYYY-MM-DD') AS date,
                a.is_featured AS is_featured,
                COALESCE(t.meta_title, te.meta_title) AS meta_title,
                COALESCE(t.meta_description, te.meta_description) AS meta_description,
                p.slug AS project_slug,
                COALESCE(pt.title, pte.title) AS project_title,
                c.name AS client_name,
                s.slug AS series_slug,
                COALESCE(st.name, ste.name) AS series_name
            FROM articles a
            LEFT JOIN article_translations t  ON t.article_id = a.id AND t.locale = ?
            LEFT JOIN article_translations te ON te.article_id = a.id AND te.locale = 'en'
            LEFT JOIN projects p ON p.id = a.project_id
            LEFT JOIN project_translations pt  ON pt.project_id = p.id AND pt.locale = ?
            LEFT JOIN project_translations pte ON pte.project_id = p.id AND pte.locale = 'en'
            LEFT JOIN clients c ON c.id = p.client_id
            LEFT JOIN series s ON s.id = a.series_id
            LEFT JOIN series_translations st  ON st.series_id = s.id AND st.locale = ?
            LEFT JOIN series_translations ste ON ste.series_id = s.id AND ste.locale = 'en'
            WHERE (a.slug = ? OR t.slug = ?) AND a.status = 'published'
            LIMIT 1
            SQL,
            [$locale, $locale, $locale, $slug, $slug],
        )->first();

        if ($row === null) {
            return null;
        }

        return new Article(
            slug: $row->getString('slug'),
            world: $row->getString('world'),
            category: $row->getNullableString('category'),
            title: $row->getString('title'),
            excerpt: $row->getNullableString('excerpt'),
            body: $row->getNullableString('body'),
            thumbImage: $row->getNullableString('thumb_image'),
            thumbAlt: $row->getNullableString('thumb_alt'),
            readMinutes: $row->getNullableInt('read_minutes'),
            publishedAt: $row->getNullableString('published_at'),
            date: $row->getNullableString('date'),
            isFeatured: $row->getBool('is_featured'),
            metaTitle: $row->getNullableString('meta_title'),
            metaDescription: $row->getNullableString('meta_description'),
            projectSlug: $row->getNullableString('project_slug'),
            projectTitle: $row->getNullableString('project_title'),
            clientName: $row->getNullableString('client_name'),
            seriesSlug: $row->getNullableString('series_slug'),
            seriesName: $row->getNullableString('series_name'),
            dateLabel: Dates::label($row->getNullableString('date'), $locale),
        );
    }

    public function localeSlugs(string $slug): array
    {
        $result = $this->select(
            <<<'SQL'
            SELECT tr.locale AS locale, COALESCE(tr.slug, a.slug) AS slug
            FROM articles a
            JOIN article_translations tr ON tr.article_id = a.id
            WHERE a.id = (
                SELECT a2.id
                FROM articles a2
                LEFT JOIN article_translations t2 ON t2.article_id = a2.id
                WHERE a2.slug = ? OR t2.slug = ?
                LIMIT 1
            )
            SQL,
            [$slug, $slug],
        );

        $map = [];
        foreach ($result->map(static fn (Row $r): array => [$r->getString('locale'), $r->getString('slug')]) as [$loc, $s]) {
            $map[$loc] = $s;
        }

        return $map;
    }

    private static function map(Row $r, string $locale): Article
    {
        return new Article(
            slug: $r->getString('slug'),
            world: $r->getString('world'),
            category: $r->getNullableString('category'),
            title: $r->getString('title'),
            excerpt: $r->getNullableString('excerpt'),
            body: $r->getNullableString('body'),
            thumbImage: $r->getNullableString('thumb_image'),
            thumbAlt: $r->getNullableString('thumb_alt'),
            readMinutes: $r->getNullableInt('read_minutes'),
            publishedAt: $r->getNullableString('published_at'),
            date: $r->getNullableString('date'),
            isFeatured: $r->getBool('is_featured'),
            metaTitle: $r->getNullableString('meta_title'),
            metaDescription: $r->getNullableString('meta_description'),
            dateLabel: Dates::label($r->getNullableString('date'), $locale),
        );
    }
}
