<?php

declare(strict_types=1);

namespace App\Repository;

use App\Domain\Article;

/**
 * Read access to blog / field-note articles. Title, excerpt and body resolve
 * for the requested locale, falling back to English.
 */
interface ArticleRepositoryInterface
{
    /**
     * Published articles across every world, newest first (published_at desc,
     * then sort, then id).
     *
     * @return list<Article>
     */
    public function all(string $locale): array;

    /**
     * Published articles in a single world (development|photography|explore),
     * newest first.
     *
     * @return list<Article>
     */
    public function byWorld(string $world, string $locale): array;

    /**
     * Published articles outside the three worlds, newest first. Feeds /blog, kept distinct from the
     * per-world indexes so a post is never listed twice.
     *
     * @return list<Article>
     */
    public function personal(string $locale): array;

    /**
     * Published articles linked to a given project (case-study related writing).
     *
     * @return list<Article>
     */
    public function byProject(string $projectSlug, string $locale): array;

    /**
     * A published article by its base slug or the locale's own slug, or null. The result carries the
     * locale's canonical slug, so a caller can 301 a base-slug request to it.
     */
    public function find(string $slug, string $locale): ?Article;

    /**
     * The locale => slug map of one article, from its base slug or any translation slug, for hreflang
     * alternates and the language switcher. Empty when the article is unknown.
     *
     * @return array<string, string>
     */
    public function localeSlugs(string $slug): array;
}
