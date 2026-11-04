<?php

declare(strict_types=1);

namespace App\Cache;

use function hash;
use function preg_match;
use function sprintf;

/**
 * Single source of truth for content cache keys and tags, so writers and invalidation never drift apart.
 * Dots, not colons: the cache rejects the PSR-6 reserved characters `{}()/\@:` before any storage call.
 * Locale is mandatory on every key: values are resolved per locale, and a locale-free key leaks languages.
 */
final readonly class ContentCacheKeys
{
    /** Coarse tag on every cached project entry, list and detail alike. */
    public const string TAG_ALL_PROJECTS = 'projects';

    /** Coarse tag on every cached article entry, list and detail alike. */
    public const string TAG_ALL_ARTICLES = 'articles';

    public static function projectsAll(string $locale): string
    {
        return 'projects_all.' . self::part($locale);
    }

    public static function projectsFeatured(string $locale): string
    {
        return 'projects_featured.' . self::part($locale);
    }

    public static function projectsByWorld(string $world, string $locale): string
    {
        return sprintf('projects_world.%s.%s', self::part($world), self::part($locale));
    }

    public static function projectsByClient(string $clientSlug, string $locale): string
    {
        return sprintf('projects_client.%s.%s', self::part($clientSlug), self::part($locale));
    }

    public static function project(string $slug, string $locale): string
    {
        return sprintf('project.%s.%s', self::part($slug), self::part($locale));
    }

    /** Per-slug tag: invalidates one project across all four locales at once. */
    public static function projectTag(string $slug): string
    {
        return 'project.' . self::part($slug);
    }

    public static function articlesAll(string $locale): string
    {
        return 'articles_all.' . self::part($locale);
    }

    public static function articlesByWorld(string $world, string $locale): string
    {
        return sprintf('articles_world.%s.%s', self::part($world), self::part($locale));
    }

    public static function articlesPersonal(string $locale): string
    {
        return 'articles_personal.' . self::part($locale);
    }

    public static function articlesByProject(string $projectSlug, string $locale): string
    {
        return sprintf('articles_project.%s.%s', self::part($projectSlug), self::part($locale));
    }

    public static function article(string $slug, string $locale): string
    {
        return sprintf('article.%s.%s', self::part($slug), self::part($locale));
    }

    /**
     * Locale-free by design: localeSlugs() maps a slug to its per-locale slugs
     * and is the one lookup whose result is the same whichever locale asked.
     */
    public static function articleLocaleSlugs(string $slug): string
    {
        return 'article_locale_slugs.' . self::part($slug);
    }

    /** Per-slug tag: invalidates one article across all four locales at once. */
    public static function articleTag(string $slug): string
    {
        return 'article.' . self::part($slug);
    }

    /**
     * Make one key component storage-safe and injective: a conservative grammar passes through readable,
     * anything else becomes 'x' + sha256. A hashed part is 65 characters, one more than the readable
     * grammar allows, so the two sets are disjoint and distinct inputs never collide.
     */
    private static function part(string $value): string
    {
        if (preg_match('/^[A-Za-z0-9_-]{1,64}$/', $value) === 1) {
            return $value;
        }

        return 'x' . hash('sha256', $value);
    }
}
