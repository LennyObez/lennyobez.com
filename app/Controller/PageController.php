<?php

declare(strict_types=1);

namespace App\Controller;

use App\Support\Contact;
use App\View\Navigation;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Pulsar\Config\I18nConfig;
use Pulsar\Http\Message\Response;
use Pulsar\I18n\Locale\LocalizedUrlGenerator;
use Pulsar\I18n\TranslatorInterface;
use Pulsar\View\Engine\TemplateEngineInterface;

use function in_array;
use function is_array;
use function is_string;
use function json_encode;
use function preg_replace;
use function str_starts_with;
use function trim;

use const JSON_UNESCAPED_SLASHES;
use const JSON_UNESCAPED_UNICODE;

/**
 * Base for public page controllers: render locale, localized SEO URLs, the locale cookie, the JSON-LD graph
 * and the localized navigation. Localized routing itself is the framework's (config/i18n.php); responses
 * use the Response static factories because no PSR-17 factory is bound in the container.
 */
abstract readonly class PageController
{
    /** One year, in seconds, for the locale-preference cookie. */
    private const int LOCALE_COOKIE_MAX_AGE = 31_536_000;

    /**
     * Route key => per-page Open Graph card id, served as /assets/og/<id>.<locale>.png by the build.
     * Routes absent here keep the world or default card.
     */
    private const array OG_IDS = [
        'development' => 'development',
        'development/services' => 'dev_services',
        'development/case-studies' => 'dev_projects',
        'development/clients' => 'dev_clients',
        // tech-stack 301s to the canonical stack page; both share its card.
        'development/stack' => 'tech_stack',
        'development/tech-stack' => 'tech_stack',
        'development/migration' => 'dev_migration',
        'development/support' => 'dev_support',
        'development/open-source' => 'open_source',
        'quote' => 'dev_plans',
        'development/belgium' => 'dev_belgium',
        'photography' => 'photography',
        'photography/services' => 'photo_services',
        'photography/galleries' => 'photo_galleries',
        'photography/clients' => 'photo_clients',
        'photography/portfolio' => 'photo_portfolio',
        'photography/behind-the-scenes' => 'behind_the_scenes',
        'photography/quote' => 'photo_quote',
        'explore' => 'explore',
        'explore/locations' => 'explore_locations',
        'explore/gear' => 'explore_gear',
        'explore/clients' => 'explore_clients',
        'explore/portfolio' => 'explore_portfolio',
        'about' => 'about',
        'contact' => 'contact',
        'blog' => 'blog',
        'colophon' => 'colophon',
        'sitemap' => 'sitemap',
        'testimonials' => 'testimonials',
        'service-areas' => 'service_areas',
        'legal' => 'legal',
    ];

    public function __construct(
        protected TemplateEngineInterface $view,
        protected LocalizedUrlGenerator $urls,
        protected TranslatorInterface $translator,
        protected I18nConfig $i18n,
    ) {}

    /**
     * The render locale, from the URL prefix only: an unprefixed URL is the default locale and is never
     * content-negotiated, so one indexable URL serves one language. Accept-Language only drives the
     * courtesy root redirect (preferredLocale()).
     */
    final protected function locale(ServerRequestInterface $request): string
    {
        /** @var mixed $prefix */
        $prefix = $request->getAttribute('_locale_prefix');

        if (is_string($prefix) && in_array($prefix, $this->i18n->supportedLocales, true)) {
            return $prefix;
        }

        return $this->i18n->defaultLocale;
    }

    /**
     * True when the request had NO locale prefix (bare "/"): the framework's
     * LocalePrefixMiddleware sets "_locale_prefix" only for prefixed URLs.
     */
    final protected function isBareRoot(ServerRequestInterface $request): bool
    {
        return $request->getAttribute('_locale_prefix') === null;
    }

    /**
     * Best locale for a bare-root visit: a supported cookie choice, else Accept-Language. It reads
     * "_negotiated_locale" because "_locale" is pinned to the default for unprefixed URLs and no longer
     * carries the visitor's language.
     */
    final protected function preferredLocale(ServerRequestInterface $request): string
    {
        /** @var mixed $cookie */
        $cookie = $request->getCookieParams()['locale'] ?? null;

        if (is_string($cookie) && in_array($cookie, $this->i18n->supportedLocales, true)) {
            return $cookie;
        }

        /** @var mixed $negotiated */
        $negotiated = $request->getAttribute('_negotiated_locale')
            ?? $request->getAttribute('_locale');

        if (is_string($negotiated) && in_array($negotiated, $this->i18n->supportedLocales, true)) {
            return $negotiated;
        }

        return $this->i18n->defaultLocale;
    }

    /**
     * Pin the translator to the canonical render locale so @t and @route emit
     * the URL's language, never the Accept-Language negotiated one (which the
     * locale middleware leaves on the translator for unprefixed requests).
     */
    final protected function applyRenderLocale(string $locale): void
    {
        $this->translator->locale = $locale;
    }

    /**
     * SEO URL bundle for a localized route key.
     *
     * @param array<string, string> $params
     * @return array{canonicalUrl: string, hreflangs: array<string, string>, localeUrls: array<string, string>}
     */
    final protected function seo(ServerRequestInterface $request, string $key, array $params = []): array
    {
        return $this->seoExplicit(
            $request,
            $this->urls->route($key, $params, $this->locale($request)),
            $this->urls->alternates($key, $params),
        );
    }

    /**
     * SEO URL bundle from an explicit canonical path + per-locale URL map.
     * Used by pages whose URL is not a simple registry key (e.g. the home).
     *
     * @param array<string, string> $localeUrls
     * @return array{canonicalUrl: string, hreflangs: array<string, string>, localeUrls: array<string, string>}
     */
    final protected function seoExplicit(
        ServerRequestInterface $request,
        string $canonicalPath,
        array $localeUrls,
    ): array {
        $base = $this->baseUrl($request);

        // hreflang belongs on canonical URLs only: a query-string variant canonicalises to the
        // clean URL, and its own absence from the set would be reported as a conflict.
        $hreflangs = [];
        if ($request->getUri()->getQuery() === '') {
            foreach ($localeUrls as $loc => $path) {
                $hreflangs[$loc] = $base . $path;
            }
        }

        return [
            'canonicalUrl' => $base . $canonicalPath,
            'hreflangs' => $hreflangs,
            'localeUrls' => $localeUrls,
        ];
    }

    /**
     * Open Graph locale (language_TERRITORY) for the render locale + alternates for
     * the other supported locales. Shared by pageData and controllers that build
     * their own $data (e.g. HomeController).
     *
     * @return array{ogLocale: string, ogLocaleAlternates: list<string>}
     */
    final protected function ogLocaleData(string $locale): array
    {
        $map = ['en' => 'en_US', 'fr' => 'fr_FR', 'nl' => 'nl_NL', 'de' => 'de_DE'];
        $alternates = [];
        foreach ($this->i18n->supportedLocales as $loc) {
            if ($loc !== $locale && isset($map[$loc])) {
                $alternates[] = $map[$loc];
            }
        }

        return ['ogLocale' => $map[$locale] ?? 'en_US', 'ogLocaleAlternates' => $alternates];
    }

    /**
     * Common view data every page needs: locale, SEO bundle, JSON-LD graph, and
     * the localized navigation (built once, shared by the server-rendered mega
     * menu and the ⌘K palette island). Pins the translator to the render locale.
     *
     * @param array<string, mixed> $extra
     * @param array<string, string> $params
     * @param ?array<string, mixed> $pageNode
     * @param list<string> $indexKeys
     * @param ?array<string, array<string, string>> $localeParams Per-locale route
     *        params (locale => params) for pages whose param differs per locale
     *        (e.g. localized article slugs); overrides $params in the hreflang
     *        alternates and the language switcher.
     * @param list<array<string, mixed>> $extraNodes
     * @param ?list<array{key: string, label: string}> $breadcrumbAncestors
     * @return array<string, mixed>
     */
    final protected function pageData(
        ServerRequestInterface $request,
        string $key,
        array $extra = [],
        array $params = [],
        ?string $breadcrumbKey = null,
        ?array $pageNode = null,
        array $indexKeys = [],
        ?array $localeParams = null,
        array $extraNodes = [],
        ?array $breadcrumbAncestors = null,
    ): array {
        $locale = $this->locale($request);
        $this->applyRenderLocale($locale);

        if ($localeParams === null) {
            $seo = $this->seo($request, $key, $params);
        } else {
            $localeUrls = [];
            foreach ($this->i18n->supportedLocales as $loc) {
                $localeUrls[$loc] = $this->urls->route($key, $localeParams[$loc] ?? $params, $loc);
            }
            $seo = $this->seoExplicit($request, $localeUrls[$locale] ?? $this->urls->route($key, $params, $locale), $localeUrls);
        }
        $nav = $this->navData($request);

        $data = [
            'locale' => $locale,
            'theme' => $this->theme($request),
            'currentPath' => $request->getUri()->getPath(),
            ...$seo,
            'jsonLd' => $this->structuredData($request, $key, $seo['canonicalUrl'], $breadcrumbKey, $pageNode, $extraNodes, $breadcrumbAncestors),
            'navJson' => $this->encodeNav($nav),
            'megaWorlds' => $nav['worlds'],
            'megaLabels' => $nav['labels'],
            ...$extra,
        ];

        // A mapped per-page card overrides whatever world or default card a controller passed.
        $ogId = self::OG_IDS[$key] ?? null;
        if ($ogId !== null) {
            $data['ogImage'] = '/assets/og/' . $ogId . '.' . $locale . '.png';
        } elseif (
            in_array($data['section'] ?? null, ['development', 'photography', 'explore'], true)
            // An explicit per-page card (e.g. a service-area city card) must survive this fallback.
            && in_array($data['ogImage'] ?? null, [null, '/assets/og/development.png', '/assets/og/photography.png', '/assets/og/explore.png'], true)
        ) {
            // Fall back to the section's localized world card, not the generic one.
            $data['ogImage'] = '/assets/og/' . $data['section'] . '.' . $locale . '.png';
        }

        // og:image and twitter:image must be absolute for social crawlers.
        $ogImage = $data['ogImage'] ?? '/assets/og/default.png';
        if (is_string($ogImage) && str_starts_with($ogImage, '/')) {
            $ogImage = $this->baseUrl($request) . $ogImage;
        }
        $data['ogImage'] = $ogImage;

        $data += $this->ogLocaleData($locale);

        // Centralized <title> so the format never drifts: most specific segment first, brand
        // last, at most three. Segments are translation keys or literal names.
        $pageTitle = $data['pageTitle'] ?? null;
        if (is_string($pageTitle) && $pageTitle !== '') {
            // translate() returns the key unchanged on a miss, so literal names pass through;
            // has() is not used because it does not resolve the file-prefixed key form.
            $resolve = function (string $s): string {
                $translated = $this->translator->translate($s);

                return $translated === '' ? $s : $translated;
            };
            $context = $data['titleContext'] ?? null;
            $main = $resolve($pageTitle);
            $contextLabel = is_string($context) && $context !== '' ? $resolve($context) : null;
            $segments = array_values(array_filter([
                $main,
                $contextLabel,
                'Lenny Obez',
            ], static fn (?string $s): bool => $s !== null && $s !== ''));
            $title = implode(' | ', $segments);
            // Search-result title budget (~60 chars): an overlong title drops its middle section
            // label so the page name and brand still fit; compliant titles are untouched.
            if ($contextLabel !== null && mb_strlen($title) > 60) {
                $title = $main . ' | Lenny Obez';
            }
            $data['metaTitle'] = $title;
        } elseif (empty($data['metaTitle'])) {
            $data['metaTitle'] = 'Lenny Obez';
        }

        // Thin-content guard: a list page whose collections are all empty emits noindex,follow,
        // and returns to the default index,follow as soon as one fills.
        if ($indexKeys !== []) {
            $allEmpty = true;
            foreach ($indexKeys as $indexKey) {
                if (($data[$indexKey] ?? null) !== []) {
                    $allEmpty = false;
                    break;
                }
            }
            if ($allEmpty) {
                $data['metaRobots'] = 'noindex, follow';
            }
        }

        return $data;
    }

    /**
     * The parsed body as a string-keyed map: PSR-7 types it array|object|null, while form posts
     * always use string field names. Declared a taint source: the copy loop would otherwise hide the visitor's input.
     *
     * @return array<string, mixed>
     * @psalm-taint-source input
     */
    final protected static function formBody(ServerRequestInterface $request): array
    {
        $body = $request->getParsedBody();

        if (!is_array($body)) {
            return [];
        }

        $fields = [];
        foreach ($body as $key => $value) {
            if (is_string($key)) {
                $fields[$key] = $value;
            }
        }

        return $fields;
    }

    /**
     * Localized navigation model. Labels via the translator, URLs via the
     * LocalizedUrlGenerator, so the mega menu and palette are correct in every
     * language.
     *
     * @return array{worlds: list<array<string, mixed>>, pages: list<array<string, string>>, labels: array<string, string>}
     */
    final protected function navData(ServerRequestInterface $request): array
    {
        return new Navigation($this->translator, $this->urls)->build($this->locale($request));
    }

    /**
     * The localized nav as a JSON string, for the ⌘K palette data island.
     */
    final protected function navJson(ServerRequestInterface $request): string
    {
        return $this->encodeNav($this->navData($request));
    }

    /**
     * The section bar's links for a world, so every world sub-page shows the same in-world navigation.
     *
     * @return list<array{label: string, href: string}>
     */
    final protected function worldSectionLinks(string $world, string $locale): array
    {
        // The header renders the label through @t, so 'label' is a translation key.
        $url = fn (string $key): string => $this->urls->route($key, [], $locale);

        // Contact closes every branch: the world links replace the general bar, so without it a
        // visitor deep in a world would lose the persistent path to the form.
        return match ($world) {
            'photography' => [
                ['label' => 'navigation.gallery', 'href' => $url('photography/galleries')],
                ['label' => 'navigation.behind_the_scenes', 'href' => $url('photography/behind-the-scenes')],
                ['label' => 'navigation.services', 'href' => $url('photography/services')],
                ['label' => 'navigation.contact', 'href' => $url('contact')],
            ],
            'explore' => [
                ['label' => 'navigation.portfolio', 'href' => $url('explore/portfolio')],
                ['label' => 'navigation.locations', 'href' => $url('explore/locations')],
                ['label' => 'navigation.gear', 'href' => $url('explore/gear')],
                ['label' => 'navigation.services', 'href' => $url('explore/services')],
                ['label' => 'navigation.contact', 'href' => $url('contact')],
            ],
            default => [
                ['label' => 'navigation.case_studies', 'href' => $url('development/case-studies')],
                ['label' => 'navigation.services', 'href' => $url('development/services')],
                ['label' => 'navigation.migration', 'href' => $url('development/migration')],
                ['label' => 'navigation.support', 'href' => $url('development/support')],
                ['label' => 'navigation.stack', 'href' => $url('development/stack')],
                ['label' => 'navigation.contact', 'href' => $url('contact')],
            ],
        };
    }

    /**
     * Renders an article at its one canonical URL (its world silo, else /blog/{slug}); any other context
     * 301s there. Shared by every article route, so the repository is passed in: each subclass injects
     * its own.
     */
    final protected function articleDetailResponse(
        ServerRequestInterface $request,
        string $slug,
        ?string $contextWorld,
        \App\Repository\ArticleRepositoryInterface $articles,
    ): ResponseInterface {
        $locale = $this->locale($request);
        $article = $articles->find($slug, $locale);

        if ($article === null) {
            return $this->html($this->view->render('errors.404', ['status' => 404, 'statusPhrase' => 'Not Found']), 404);
        }

        $worlds = ['development', 'photography', 'explore'];
        $world = in_array($article->world, $worlds, true) ? $article->world : null;

        // One canonical URL per article. $article->slug is the locale's own slug, so a request
        // with both the wrong context and the wrong slug reaches its home in a single 301.
        if ($world !== $contextWorld) {
            $home = $world !== null
                ? $this->urls->route($world . '/articles', [], $locale)
                : $this->urls->route('blog', [], $locale);

            return $this->redirect($home . '/' . $article->slug, 301);
        }

        // Right context, but the base slug where this locale has its own: 301 to the locale's slug.
        if ($slug !== $article->slug) {
            $listing = $world !== null
                ? $this->urls->route($world . '/articles', [], $locale)
                : $this->urls->route('blog', [], $locale);

            return $this->redirect($listing . '/' . $article->slug, 301);
        }

        // The slug differs per language, so alternates and the switcher need each locale's own.
        $slugByLocale = $articles->localeSlugs($article->slug);
        $localeParams = [];
        foreach ($this->i18n->supportedLocales as $loc) {
            $localeParams[$loc] = ['slug' => $slugByLocale[$loc] ?? $article->slug];
        }

        // Per-article OG cards are named after the French slug in every locale. The file is checked
        // on disk, so a card not generated yet falls back to the world card instead of a broken image.
        $ogCardSlug = $slugByLocale['fr'] ?? $article->slug;
        $ogCard = is_file(public_path('assets/og/art_' . $ogCardSlug . '.' . $locale . '.png'))
            ? '/assets/og/art_' . $ogCardSlug . '.' . $locale . '.png'
            : null;

        // The article's listing in its own order, so the related grid and prev/next neighbours
        // always match what the index shows.
        $pool = $world !== null ? $articles->byWorld($world, $locale) : $articles->personal($locale);

        // The pool is newest-first, so prev is the older post and next the newer one; its slugs are
        // already the locale's own, so the links need no further lookup.
        $position = null;
        foreach ($pool as $i => $candidate) {
            if ($candidate->slug === $slug) {
                $position = $i;
                break;
            }
        }
        $nextArticle = $position !== null && $position > 0 ? $pool[$position - 1] : null;
        $prevArticle = $position !== null ? ($pool[$position + 1] ?? null) : null;

        $related = array_slice(
            array_values(array_filter(
                $pool,
                static fn (\App\Domain\Article $a): bool => $a->slug !== $slug,
            )),
            0,
            3,
        );

        if ($world !== null) {
            $routeKey = $world . '/articles.detail';
            $listingUrl = $this->urls->route($world . '/articles', [], $locale);
            $crumbs = [
                ['href' => $this->urls->route($world, [], $locale), 'label' => $this->translator->translate('navigation.' . $world)],
                ['href' => $listingUrl, 'label' => $this->translator->translate('navigation.articles')],
            ];
            $sectionBar = ['world' => 'navigation.' . $world, 'tagline' => 'navigation.articles', 'links' => $this->worldSectionLinks($world, $locale)];
            $section = $world;
            $titleContext = 'navigation.' . $world;
            $breadcrumbKey = 'navigation.articles';
        } else {
            $routeKey = 'blog.post';
            $listingUrl = $this->urls->route('blog', [], $locale);
            $crumbs = [
                ['href' => $listingUrl, 'label' => $this->translator->translate('navigation.blog')],
            ];
            $sectionBar = ['world' => 'navigation.blog', 'tagline' => 'sectionbar.blog', 'links' => $this->generalSectionLinks($locale)];
            $section = 'neutral';
            $titleContext = 'navigation.blog';
            $breadcrumbKey = 'navigation.blog';
        }

        // BlogPosting node, eligible for the article rich result; author and publisher reference
        // the shared graph entities.
        $base = $this->baseUrl($request);
        // ISO 8601 with the DST-aware Belgian offset: a date without a time zone is flagged.
        $datePublished = null;
        if ($article->publishedAt !== null) {
            try {
                $datePublished = new \DateTimeImmutable($article->publishedAt, new \DateTimeZone('Europe/Brussels'))->format('c');
            } catch (\Exception) {
                $datePublished = substr(str_replace(' ', 'T', $article->publishedAt), 0, 19);
            }
        }
        $plainBody = $article->body !== null ? trim((string) preg_replace('/\s+/', ' ', strip_tags($article->body))) : '';
        // Structured data needs a raster (image search ignores SVG); each article SVG has
        // .avif/.webp/.jpg renditions beside it.
        $schemaImage = null;
        if ($article->thumbImage !== null) {
            $rasterBase = (string) preg_replace('/\.svg$/', '', $article->thumbImage);
            $schemaImage = $rasterBase !== $article->thumbImage
                ? [$base . $rasterBase . '.jpg', $base . $rasterBase . '.webp', $base . $rasterBase . '.avif']
                : $base . $article->thumbImage;
        }
        $blogPostingNode = array_filter([
            '@type' => 'BlogPosting',
            'name' => $article->title,
            'headline' => $article->title,
            'description' => $article->excerpt,
            'datePublished' => $datePublished,
            'dateModified' => $datePublished,
            'author' => ['@id' => $base . '/#lenny'],
            'publisher' => ['@id' => $base . '/#org'],
            'image' => $schemaImage,
            'articleSection' => $this->translator->translate('navigation.' . ($world ?? 'blog')),
            'wordCount' => $plainBody !== '' ? count(explode(' ', $plainBody)) : null,
        ], static fn (mixed $v): bool => $v !== null && $v !== '');
        // An article's subject is its topic, not the author, so the default `about` is suppressed;
        // structuredData() strips the explicit null.
        $blogPostingNode['about'] = null;

        return $this->html($this->view->render('theme.blog.post', $this->pageData($request, $routeKey, [
            'section' => $section,
            // No world segment in article titles: editorial titles are long enough on their own
            // for the ~60-char budget. A per-locale meta_title overrides when set.
            'pageTitle' => $article->metaTitle ?? $article->title,
            // The dedicated meta_description (at most 155 chars) wins over the excerpt, which
            // runs longer than search snippets show.
            'metaDescription' => $article->metaDescription ?? $article->excerpt ?? '',
            'ogType' => 'article',
            'ogImage' => $ogCard,
            'styles' => ['/assets/post-end.min.css'],
            'scripts' => ['/assets/spotlight.min.js', '/assets/post-end.min.js', '/assets/blog.min.js'],
            'article' => $article,
            'prevArticle' => $prevArticle,
            'nextArticle' => $nextArticle,
            'related' => $related,
            'relatedBase' => $listingUrl,
            'crumbs' => $crumbs,
            'sectionBar' => $sectionBar,
        ], params: ['slug' => $article->slug], breadcrumbKey: $breadcrumbKey, pageNode: $blogPostingNode, localeParams: $localeParams)));
    }

    /**
     * The section bar's links for neutral / general pages (no single world):
     * the cross-world portfolio plus the main about/blog/contact destinations.
     *
     * @return list<array{label: string, href: string}>
     */
    final protected function generalSectionLinks(string $locale): array
    {
        return new Navigation($this->translator, $this->urls)->generalLinks($locale);
    }

    /**
     * @param array{worlds: list<array<string, mixed>>, pages: list<array<string, string>>, labels: array<string, string>} $nav
     */
    private function encodeNav(array $nav): string
    {
        // One encoder for every nav data island, error pages included.
        return new Navigation($this->translator, $this->urls)->json($nav);
    }

    /**
     * The page's JSON-LD <script>: one @graph on every page (Person, Organization, WebSite shared by @id),
     * plus an optional localized BreadcrumbList and the page-type node the controller supplies.
     *
     * @param ?string $breadcrumbKey 'navigation.*' key naming the current page
     * @param ?array<string, mixed> $pageNode a schema.org node for THIS page,
     *        merged into the graph and linked to the shared entities by @id.
     *        `@id`/`url`/`isPartOf`/`inLanguage`/`about` are auto-filled if absent.
     * @param list<array<string, mixed>> $extraNodes Extra @graph nodes (e.g. licensable ImageObject entries).
     * @param ?list<array{key: string, label: string}> $breadcrumbAncestors
     */
    final protected function structuredData(
        ServerRequestInterface $request,
        string $key,
        string $canonicalUrl,
        ?string $breadcrumbKey = null,
        ?array $pageNode = null,
        array $extraNodes = [],
        ?array $breadcrumbAncestors = null,
    ): string {
        $base = $this->baseUrl($request);
        $homeUrl = $base . $this->urls->route('home', [], $this->locale($request));

        $person = [
            '@type' => 'Person',
            '@id' => $base . '/#lenny',
            'name' => 'Lenny Obez',
            'givenName' => 'Lenny',
            'familyName' => 'Obez',
            'jobTitle' => ['Senior full-stack developer', 'Digital strategist', 'Photographer'],
            'description' => 'Senior full-stack developer, digital strategist and professional photographer based in Huy, Belgium. Builder of Belgian national election platforms and the Pulsar PHP framework.',
            'url' => $homeUrl,
            'image' => $base . '/assets/og/default.png',
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => 'Rue Ste Catherine 12/000A',
                'addressLocality' => 'Huy',
                'postalCode' => '4500',
                'addressRegion' => 'Liège',
                'addressCountry' => 'BE',
            ],
            'telephone' => '+32495733136',
            'knowsLanguage' => ['en', 'fr', 'nl', 'de'],
            'knowsAbout' => [
                'PHP', 'Laravel', 'Symfony', 'Rust', 'TypeScript', 'Vue.js', 'PostgreSQL', 'AWS',
                'HTTP/3', 'Redis', 'Web performance', 'Web security',
                'Photography', 'Climbing',
            ],
            'hasOccupation' => [
                '@type' => 'Occupation',
                'name' => 'Senior full-stack developer',
                'occupationLocation' => ['@type' => 'City', 'name' => 'Huy, Belgium'],
                'skills' => 'PHP, Laravel, Vue.js, Rust, AWS, HTTP/3, Redis, web security',
            ],
            'alumniOf' => [
                [
                    '@type' => 'EducationalOrganization',
                    'name' => 'Collège Saint-Quirin',
                    'url' => 'https://www.st-quirin.be/',
                    'address' => [
                        '@type' => 'PostalAddress',
                        'streetAddress' => 'Rue Entre-Deux-Portes 75',
                        'addressLocality' => 'Huy',
                        'postalCode' => '4500',
                        'addressRegion' => 'Liège',
                        'addressCountry' => 'BE',
                    ],
                ],
                [
                    '@type' => 'EducationalOrganization',
                    'name' => "Institut de l'Instruction Chrétienne, Abbaye de Flône",
                    'url' => 'https://www.flone.be/',
                    'address' => [
                        '@type' => 'PostalAddress',
                        'streetAddress' => 'Chaussée Romaine 2',
                        'addressLocality' => 'Amay',
                        'postalCode' => '4540',
                        'addressRegion' => 'Liège',
                        'addressCountry' => 'BE',
                    ],
                ],
            ],
            // Every entry carries a public verification URL or an official register identifier.
            // Only completed programmes are declared, and each keeps its full name so an exam
            // preparation programme is never mistaken for the vendor exam itself.
            'hasCredential' => [
                [
                    '@type' => 'EducationalOccupationalCredential',
                    'name' => 'Remote pilot certificate of competency A1/A3 (EU 2019/947)',
                    'credentialCategory' => 'certification',
                    'identifier' => 'BEL-RP-x8rvdlvpqu90',
                    'dateCreated' => '2026-07-16',
                    'expires' => '2031-07-16',
                    'recognizedBy' => [
                        '@type' => 'GovernmentOrganization',
                        'name' => 'Belgian Civil Aviation Authority',
                        'url' => 'https://mobilit.belgium.be/',
                    ],
                    'validIn' => ['@type' => 'Country', 'name' => 'BE'],
                ],
                [
                    '@type' => 'EducationalOccupationalCredential',
                    'name' => 'UAS operator registration (EU 2019/947)',
                    'credentialCategory' => 'registration',
                    'identifier' => 'BELv58v5sfl69hk1',
                    'recognizedBy' => [
                        '@type' => 'GovernmentOrganization',
                        'name' => 'Belgian Civil Aviation Authority',
                        'url' => 'https://mobilit.belgium.be/',
                    ],
                    'validIn' => ['@type' => 'Country', 'name' => 'BE'],
                ],
                [
                    '@type' => 'EducationalOccupationalCredential',
                    'name' => 'Google Cybersecurity Professional Certificate',
                    'credentialCategory' => 'certificate',
                    'identifier' => '9VAL0V7B2A9I',
                    'dateCreated' => '2026-08-05',
                    'url' => 'https://coursera.org/verify/professional-cert/9VAL0V7B2A9I',
                    'recognizedBy' => [
                        '@type' => 'Organization',
                        'name' => 'Google',
                        'url' => 'https://grow.google/certificates/cybersecurity/',
                    ],
                ],
                [
                    '@type' => 'EducationalOccupationalCredential',
                    'name' => 'Microsoft Cybersecurity Architecture Professional Certificate',
                    'credentialCategory' => 'certificate',
                    'identifier' => '7R5PESB60S0Y',
                    'dateCreated' => '2026-08-05',
                    'url' => 'https://coursera.org/verify/professional-cert/7R5PESB60S0Y',
                    'recognizedBy' => [
                        '@type' => 'Organization',
                        'name' => 'Microsoft',
                        'url' => 'https://www.microsoft.com/',
                    ],
                ],
                [
                    '@type' => 'EducationalOccupationalCredential',
                    'name' => 'Google AI Professional Certificate',
                    'credentialCategory' => 'certificate',
                    'identifier' => 'SS7DUEM5YVXG',
                    'dateCreated' => '2026-08-06',
                    'url' => 'https://coursera.org/verify/professional-cert/SS7DUEM5YVXG',
                    'recognizedBy' => [
                        '@type' => 'Organization',
                        'name' => 'Google',
                        'url' => 'https://grow.google/certificates/',
                    ],
                ],
                [
                    '@type' => 'EducationalOccupationalCredential',
                    'name' => 'Google AI Essentials Specialization',
                    'credentialCategory' => 'certificate',
                    'identifier' => 'JUP2QHMR396A',
                    'dateCreated' => '2026-08-06',
                    'url' => 'https://coursera.org/verify/specialization/JUP2QHMR396A',
                    'recognizedBy' => [
                        '@type' => 'Organization',
                        'name' => 'Google',
                        'url' => 'https://grow.google/certificates/',
                    ],
                ],
                [
                    '@type' => 'EducationalOccupationalCredential',
                    'name' => 'Google Business Intelligence Professional Certificate',
                    'credentialCategory' => 'certificate',
                    'identifier' => '1BFM2ME1T1A9',
                    'dateCreated' => '2026-08-06',
                    'url' => 'https://coursera.org/verify/professional-cert/1BFM2ME1T1A9',
                    'recognizedBy' => [
                        '@type' => 'Organization',
                        'name' => 'Google',
                        'url' => 'https://grow.google/certificates/',
                    ],
                ],
                [
                    '@type' => 'EducationalOccupationalCredential',
                    'name' => 'IBM and ISC2 Cybersecurity Specialist Professional Certificate',
                    'credentialCategory' => 'certificate',
                    'identifier' => 'IT89WQD9XR31',
                    'dateCreated' => '2026-08-06',
                    'url' => 'https://coursera.org/verify/professional-cert/IT89WQD9XR31',
                    'recognizedBy' => [
                        [
                            '@type' => 'Organization',
                            'name' => 'IBM',
                            'url' => 'https://www.ibm.com/training/',
                        ],
                        [
                            '@type' => 'Organization',
                            'name' => 'ISC2',
                            'url' => 'https://www.isc2.org/',
                        ],
                    ],
                ],
                [
                    '@type' => 'EducationalOccupationalCredential',
                    'name' => 'Certified in Cybersecurity Specialization',
                    'credentialCategory' => 'certificate',
                    'identifier' => 'LS7US76QS5DM',
                    'dateCreated' => '2026-08-06',
                    'url' => 'https://coursera.org/verify/specialization/LS7US76QS5DM',
                    'recognizedBy' => [
                        '@type' => 'Organization',
                        'name' => 'ISC2',
                        'url' => 'https://www.isc2.org/',
                    ],
                ],
                [
                    '@type' => 'EducationalOccupationalCredential',
                    'name' => 'Microsoft Enterprise AI Governance, Ethics & Security Professional Certificate',
                    'credentialCategory' => 'certificate',
                    'identifier' => '3JX39TZ0LR85',
                    'dateCreated' => '2026-08-06',
                    'url' => 'https://coursera.org/verify/professional-cert/3JX39TZ0LR85',
                    'recognizedBy' => [
                        '@type' => 'Organization',
                        'name' => 'Microsoft',
                        'url' => 'https://www.microsoft.com/',
                    ],
                ],
                [
                    '@type' => 'EducationalOccupationalCredential',
                    'name' => 'IBM Full Stack Software Developer Professional Certificate',
                    'credentialCategory' => 'certificate',
                    'identifier' => '9PGB5I3BITMV',
                    'dateCreated' => '2026-08-13',
                    'url' => 'https://coursera.org/verify/professional-cert/9PGB5I3BITMV',
                    'recognizedBy' => [
                        '@type' => 'Organization',
                        'name' => 'IBM',
                        'url' => 'https://www.ibm.com/training/',
                    ],
                ],
                [
                    '@type' => 'EducationalOccupationalCredential',
                    'name' => 'IBM DevOps and Software Engineering Professional Certificate',
                    'credentialCategory' => 'certificate',
                    'identifier' => 'BOOJT4SASGKE',
                    'dateCreated' => '2026-08-15',
                    'url' => 'https://coursera.org/verify/professional-cert/BOOJT4SASGKE',
                    'recognizedBy' => [
                        '@type' => 'Organization',
                        'name' => 'IBM',
                        'url' => 'https://www.ibm.com/training/',
                    ],
                ],
                [
                    '@type' => 'EducationalOccupationalCredential',
                    'name' => 'IBM Front-End Developer Professional Certificate',
                    'credentialCategory' => 'certificate',
                    'identifier' => 'SGEJDV359DJY',
                    'dateCreated' => '2026-08-15',
                    'url' => 'https://coursera.org/verify/professional-cert/SGEJDV359DJY',
                    'recognizedBy' => [
                        '@type' => 'Organization',
                        'name' => 'IBM',
                        'url' => 'https://www.ibm.com/training/',
                    ],
                ],
                [
                    '@type' => 'EducationalOccupationalCredential',
                    'name' => 'IBM Back-End Development Professional Certificate',
                    'credentialCategory' => 'certificate',
                    'identifier' => 'I0K23NGB8H5Y',
                    'dateCreated' => '2026-08-15',
                    'url' => 'https://coursera.org/verify/professional-cert/I0K23NGB8H5Y',
                    'recognizedBy' => [
                        '@type' => 'Organization',
                        'name' => 'IBM',
                        'url' => 'https://www.ibm.com/training/',
                    ],
                ],
                [
                    '@type' => 'EducationalOccupationalCredential',
                    'name' => 'Microsoft Back-End Developer Professional Certificate',
                    'credentialCategory' => 'certificate',
                    'identifier' => 'RKFY5QC94QQY',
                    'dateCreated' => '2026-08-15',
                    'url' => 'https://coursera.org/verify/professional-cert/RKFY5QC94QQY',
                    'recognizedBy' => [
                        '@type' => 'Organization',
                        'name' => 'Microsoft',
                        'url' => 'https://www.microsoft.com/',
                    ],
                ],
                [
                    '@type' => 'EducationalOccupationalCredential',
                    'name' => 'Full-Stack Web Development Specialization',
                    'credentialCategory' => 'certificate',
                    'identifier' => 'E3WB2M4EEQBD',
                    'dateCreated' => '2026-08-15',
                    'url' => 'https://coursera.org/verify/specialization/E3WB2M4EEQBD',
                    'recognizedBy' => [
                        '@type' => 'Organization',
                        'name' => 'University of London',
                        'url' => 'https://london.ac.uk/',
                    ],
                ],
                [
                    '@type' => 'EducationalOccupationalCredential',
                    'name' => 'Cybersecurity Fundamentals Specialization',
                    'credentialCategory' => 'certificate',
                    'identifier' => 'YQEQTEY3ZGLR',
                    'dateCreated' => '2026-08-15',
                    'url' => 'https://coursera.org/verify/specialization/YQEQTEY3ZGLR',
                    'recognizedBy' => [
                        '@type' => 'Organization',
                        'name' => 'IBM',
                        'url' => 'https://www.ibm.com/training/',
                    ],
                ],
                [
                    '@type' => 'EducationalOccupationalCredential',
                    'name' => 'Microsoft Full-Stack Developer Professional Certificate',
                    'credentialCategory' => 'certificate',
                    'identifier' => 'F7X2OCFE9QH6',
                    'dateCreated' => '2026-08-16',
                    'url' => 'https://coursera.org/verify/professional-cert/F7X2OCFE9QH6',
                    'recognizedBy' => [
                        '@type' => 'Organization',
                        'name' => 'Microsoft',
                        'url' => 'https://www.microsoft.com/',
                    ],
                ],
                [
                    '@type' => 'EducationalOccupationalCredential',
                    'name' => 'Open Source Software Development, Linux and Git Specialization',
                    'credentialCategory' => 'certificate',
                    'identifier' => 'TISYOUKMBUQD',
                    'dateCreated' => '2026-08-16',
                    'url' => 'https://coursera.org/verify/specialization/TISYOUKMBUQD',
                    'recognizedBy' => [
                        '@type' => 'Organization',
                        'name' => 'The Linux Foundation',
                        'url' => 'https://www.linuxfoundation.org/',
                    ],
                ],
                [
                    '@type' => 'EducationalOccupationalCredential',
                    'name' => 'Oracle Cloud and AI Specialization',
                    'credentialCategory' => 'certificate',
                    'identifier' => 'WE2D081JIZUQ',
                    'dateCreated' => '2026-08-16',
                    'url' => 'https://coursera.org/verify/specialization/WE2D081JIZUQ',
                    'recognizedBy' => [
                        '@type' => 'Organization',
                        'name' => 'Oracle',
                        'url' => 'https://www.oracle.com/',
                    ],
                ],
                [
                    '@type' => 'EducationalOccupationalCredential',
                    'name' => 'Intel® AI Fundamentals Specialization',
                    'credentialCategory' => 'certificate',
                    'identifier' => 'BXUBPK8VSAWD',
                    'dateCreated' => '2026-08-16',
                    'url' => 'https://coursera.org/verify/specialization/BXUBPK8VSAWD',
                    'recognizedBy' => [
                        '@type' => 'Organization',
                        'name' => 'Intel',
                        'url' => 'https://www.intel.com/',
                    ],
                ],
                [
                    '@type' => 'EducationalOccupationalCredential',
                    'name' => 'Introduction to Business Strategy Specialization',
                    'credentialCategory' => 'certificate',
                    'identifier' => 'G3NUOAXCODWF',
                    'dateCreated' => '2026-08-16',
                    'url' => 'https://coursera.org/verify/specialization/G3NUOAXCODWF',
                    'recognizedBy' => [
                        '@type' => 'Organization',
                        'name' => 'Harvard Business School Online',
                        'url' => 'https://online.hbs.edu/',
                    ],
                ],
                [
                    '@type' => 'EducationalOccupationalCredential',
                    'name' => 'Microsoft Front-End Developer Professional Certificate',
                    'credentialCategory' => 'certificate',
                    'identifier' => '83SC3IFPU2GC',
                    'dateCreated' => '2026-08-19',
                    'url' => 'https://coursera.org/verify/professional-cert/83SC3IFPU2GC',
                    'recognizedBy' => [
                        '@type' => 'Organization',
                        'name' => 'Microsoft',
                        'url' => 'https://www.microsoft.com/',
                    ],
                ],
                [
                    '@type' => 'EducationalOccupationalCredential',
                    'name' => 'AWS Cloud Solutions Architect Professional Certificate',
                    'credentialCategory' => 'certificate',
                    'identifier' => 'IN6AIMMZVNT4',
                    'dateCreated' => '2026-08-19',
                    'url' => 'https://coursera.org/verify/professional-cert/IN6AIMMZVNT4',
                    'recognizedBy' => [
                        '@type' => 'Organization',
                        'name' => 'Amazon Web Services',
                        'url' => 'https://aws.amazon.com/training/',
                    ],
                ],
            ],
            'worksFor' => ['@id' => $base . '/#org'],
            'sameAs' => [
                'https://github.com/LennyObez',
                'https://www.linkedin.com/in/lennyobez',
                'https://www.instagram.com/lennyobez',
                'https://x.com/LennyObez',
                'https://www.youtube.com/@LennyObez',
                'https://www.facebook.com/lennyobez',
                'https://www.tiktok.com/@lenny.obez',
                'https://www.behance.net/lennyobez',
                'https://medium.com/@lennyobez',
                'https://www.digitalwallonia.be/fr/cartographie/lenny-obez/',
                'https://www.sortlist.be/fr/agency/lennyobez',
                'https://unsettledaltitude.com/collectif/equipe/lenny/',
                'https://www.pagesdor.be/entreprise/Huy/L13433699/Lenny+Obez/',
                'https://www.visithuy.be/commerce/lenny-obez',
                'https://www.yelp.com/biz/lenny-obez-huy',
                'https://www.infobel.com/fr/belgium/lenny_obez/huy/BE105618356/businessdetails.aspx',
                'https://fr.cylex-belgie.be/entreprise/lenny+obez-13150076.html',
                'https://open-winkel.be/hoei/lenny-obez-199535',
                'https://www.wikidata.org/wiki/Q140380118',
                'https://fr.pinterest.com/lennyobez/',
            ],
        ];

        $organization = [
            // LocalBusiness (explicit) so local-SEO crawlers detect the local entity;
            // ProfessionalService is a LocalBusiness subtype, Organization is the base.
            '@type' => ['Organization', 'LocalBusiness', 'ProfessionalService'],
            '@id' => $base . '/#org',
            'name' => 'Lenny Obez',
            'legalName' => 'Obez, Lenny Ind.',
            'vatID' => 'BE0713634146',
            'taxID' => '0713.634.146',
            'url' => $base . '/',
            'founder' => ['@id' => $base . '/#lenny'],
            'telephone' => '+32495733136',
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => 'Rue Ste Catherine 12/000A',
                'addressLocality' => 'Huy',
                'postalCode' => '4500',
                'addressRegion' => 'Liège',
                'addressCountry' => 'BE',
            ],
            // Ties the postal address to the business listing, the documented association; a
            // visible sitewide map link is not required and would add an outbound link everywhere.
            'hasMap' => 'https://g.page/LennyObez',
            'areaServed' => ['BE', 'LU', 'FR', 'NL', 'DE'],
            'knowsLanguage' => ['en', 'fr', 'nl', 'de'],
            'geo' => [
                '@type' => 'GeoCoordinates',
                'latitude' => 50.5187,
                'longitude' => 5.2391,
            ],
            'priceRange' => '€€€',
            // The combined three-world mark represents the business, as an ImageObject so its
            // dimensions travel with it (well above the 112x112 minimum search engines require).
            // `image` below is a social card, not a logo.
            'logo' => [
                '@type' => 'ImageObject',
                'url' => $base . '/assets/images/brand/press/lo-combined.png',
                'width' => 1024,
                'height' => 1024,
            ],
            'image' => $base . '/assets/og/default.png',
            'sameAs' => [
                'https://g.page/LennyObez',
                'https://maps.apple/p/X7YahhQq_I89vA',
                'https://fr-be.trustpilot.com/review/lennyobez.com',
                'https://www.facebook.com/lennyobez',
                'https://www.instagram.com/lennyobez',
                'https://www.linkedin.com/in/lennyobez',
                'https://www.youtube.com/@LennyObez',
                'https://x.com/LennyObez',
                'https://www.tiktok.com/@lenny.obez',
                'https://www.pagesdor.be/entreprise/Huy/L13433699/Lenny+Obez/',
                'https://www.visithuy.be/commerce/lenny-obez',
                'https://www.yelp.com/biz/lenny-obez-huy',
                'https://www.infobel.com/fr/belgium/lenny_obez/huy/BE105618356/businessdetails.aspx',
                'https://fr.cylex-belgie.be/entreprise/lenny+obez-13150076.html',
                'https://open-winkel.be/hoei/lenny-obez-199535',
                // No knowledge-base entity URI here: that entity is typed as a human, so it stays on
                // the Person node; the business is identified by its VAT and company register entries.
                'https://kbopub.economie.fgov.be/kbopub/toonondernemingps.html?lang=fr&ondernemingsnummer=713634146',
            ],
        ];

        $website = [
            '@type' => 'WebSite',
            '@id' => $base . '/#website',
            'name' => 'Lenny Obez',
            'url' => $base . '/',
            'inLanguage' => ['en', 'fr', 'nl', 'de'],
            'publisher' => ['@id' => $base . '/#lenny'],
        ];

        $graph = [$person, $organization, $website];

        if ($pageNode !== null) {
            // Auto-fill the identity links the controller did not set. `about` defaults to the
            // site's Person only when the node declares no subject; array_key_exists lets an
            // explicit null suppress it, and the null filter then drops the key.
            $merged = [
                '@id' => $canonicalUrl . '#page',
                'url' => $canonicalUrl,
                'isPartOf' => ['@id' => $base . '/#website'],
                'inLanguage' => $this->locale($request),
                ...(array_key_exists('about', $pageNode) ? [] : ['about' => ['@id' => $base . '/#lenny']]),
                ...$pageNode,
            ];
            $graph[] = array_filter($merged, static fn (mixed $v): bool => $v !== null);
        }

        foreach ($extraNodes as $node) {
            $graph[] = $node;
        }

        $breadcrumb = $this->breadcrumbList($key, $breadcrumbKey, $pageNode, $base, $homeUrl, $canonicalUrl, $this->locale($request), $breadcrumbAncestors);
        if ($breadcrumb !== null) {
            $graph[] = $breadcrumb;
        }

        $json = json_encode(
            ['@context' => 'https://schema.org', '@graph' => $graph],
            JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_THROW_ON_ERROR,
        );

        return '<script type="application/ld+json">' . $json . '</script>';
    }

    /**
     * ImageObject nodes for every original photograph a page displays, from the ImageCatalog manifest
     * shared with the IPTC embedding. Images held under publication rights only carry their owner's
     * authorship and no licence fields.
     *
     * @return list<array<string, mixed>>
     */
    final protected function imageLicenseNodesFor(ServerRequestInterface $request, string $pageKey): array
    {
        $base = $this->baseUrl($request);
        $nodes = [];

        foreach (\App\Support\ImageCatalog::PAGES[$pageKey] ?? [] as $img) {
            $alt = $this->translator->translate($img['altKey']);
            $about = null;
            if ($img['subjectLenny'] ?? false) {
                $about = ['@type' => 'Person', '@id' => $base . '/#lenny', 'name' => 'Lenny Obez'];
            } elseif (isset($img['subjectPerson'])) {
                $about = $img['subjectPerson'];
            }

            if ($img['thirdPartyRights'] ?? false) {
                // Owned by someone else: state their authorship, claim nothing.
                $nodes[] = array_filter([
                    '@type' => 'ImageObject',
                    'contentUrl' => $base . $img['path'],
                    'name' => $alt,
                    'caption' => $alt,
                    'width' => $img['width'],
                    'height' => $img['height'],
                    'encodingFormat' => 'image/jpeg',
                    'about' => $about,
                    'creator' => array_filter([
                        '@type' => 'Person',
                        'name' => $img['creator'],
                        'sameAs' => $img['creatorSameAs'] ?? null,
                    ]),
                    'creditText' => $img['credit'],
                    'copyrightHolder' => ['@type' => 'Person', 'name' => $img['creator']],
                    'copyrightNotice' => $img['copyrightNotice'],
                ], static fn (mixed $v): bool => $v !== null);

                continue;
            }

            $nodes[] = $this->imageLicenseNode(
                $request,
                $img['path'],
                $alt,
                $alt,
                $img['width'],
                $img['height'],
                creditText: $img['credit'] ?? null,
                creatorName: $img['creator'] ?? null,
                contentLocation: $img['location'] ?? null,
                about: $about,
                dateCreated: $img['dateCreated'] ?? null,
                copyrightYear: $img['year'] ?? 2026,
                camera: $img['camera'] ?? null,
                lens: $img['lens'] ?? null,
                exposure: $img['exposure'] ?? null,
            );
        }

        return $nodes;
    }

    /**
     * ImageObject node for a photograph. Values must stay aligned with the IPTC/XMP embedded in the file,
     * because structured data wins when both exist; it fills every image-licence field search engines
     * read, plus provenance (the rights owner may differ from the photographer).
     *
     * @param list<string> $keywords
     * @param ?array<string, mixed> $about
     * @return array<string, mixed>
     */
    final protected function imageLicenseNode(
        ServerRequestInterface $request,
        string $path,
        string $name,
        string $caption,
        int $width,
        int $height,
        ?string $creditText = null,
        ?string $creatorName = null,
        ?string $contentLocation = null,
        array $keywords = [],
        ?array $about = null,
        ?string $dateCreated = null,
        int $copyrightYear = 2026,
        ?string $camera = null,
        ?string $lens = null,
        ?string $exposure = null,
        bool $licensable = false,
    ): array {
        $exifData = array_values(array_filter([
            $camera !== null ? ['@type' => 'PropertyValue', 'name' => 'Camera', 'value' => $camera] : null,
            $lens !== null ? ['@type' => 'PropertyValue', 'name' => 'Lens', 'value' => $lens] : null,
            $exposure !== null ? ['@type' => 'PropertyValue', 'name' => 'Exposure', 'value' => $exposure] : null,
        ]));
        $base = $this->baseUrl($request);
        $locale = $this->locale($request);
        $legalUrl = $base . $this->urls->route('legal', [], $locale);
        $format = match (strtolower((string) pathinfo($path, PATHINFO_EXTENSION))) {
            'jpg', 'jpeg' => 'image/jpeg',
            'webp' => 'image/webp',
            'avif' => 'image/avif',
            'png' => 'image/png',
            default => null,
        };

        return array_filter([
            '@type' => 'ImageObject',
            'contentUrl' => $base . $path,
            'name' => $name,
            'caption' => $caption,
            'width' => $width,
            'height' => $height,
            'encodingFormat' => $format,
            'dateCreated' => $dateCreated,
            'exifData' => $exifData !== [] ? $exifData : null,
            'contentLocation' => $contentLocation !== null
                ? ['@type' => 'Place', 'name' => $contentLocation]
                : null,
            'keywords' => $keywords !== [] ? implode(', ', $keywords) : null,
            'about' => $about,
            'creator' => $creatorName === null || $creatorName === 'Lenny Obez'
                ? ['@type' => 'Person', '@id' => $base . '/#lenny', 'name' => 'Lenny Obez']
                : ['@type' => 'Person', 'name' => $creatorName],
            // Must match the IPTC Credit Line embedded in the files.
            'creditText' => $creditText ?? 'Photo : Lenny Obez · lennyobez.com',
            // The rights owner can differ from `creator` when a third party's shot had its rights
            // assigned to the site owner.
            'copyrightHolder' => ['@id' => $base . '/#lenny'],
            'copyrightYear' => $copyrightYear,
            'copyrightNotice' => '© ' . $copyrightYear . ' Lenny Obez - Tous droits réservés. All rights reserved.',
            'license' => $legalUrl,
            'usageInfo' => $legalUrl,
            // Site images are protected by default; only galleries and client deliveries are
            // licensable and point at the acquisition page. Protected images reuse the legal URL,
            // since the field may share a URL with `license` and omitting it raises a warning.
            'acquireLicensePage' => $licensable
                ? $base . $this->urls->route('photography/quote', [], $locale) . '#licences'
                : $legalUrl,
        ], static fn (mixed $v): bool => $v !== null);
    }

    /**
     * The BreadcrumbList node, its ancestor trail derived from the route key and localized so it matches
     * the visible trail. Null when the page declares no breadcrumb.
     *
     * @param ?array<string, mixed> $pageNode
     * @param ?list<array{key: string, label: string}> $breadcrumbAncestors Explicit
     *        ancestor crumbs for a page whose route key does not encode its parent trail;
     *        overrides the segment-derived ancestors.
     * @return ?array<string, mixed>
     */
    private function breadcrumbList(
        string $key,
        ?string $breadcrumbKey,
        ?array $pageNode,
        string $base,
        string $homeUrl,
        string $canonicalUrl,
        string $locale,
        ?array $breadcrumbAncestors = null,
    ): ?array {
        if ($breadcrumbKey === null) {
            return null;
        }

        $items = [['name' => $this->translator->translate('navigation.home'), 'item' => $homeUrl]];

        // Only a segment-derived route (the else branch) can be a detail page; an
        // explicit ancestor trail leaf always uses its breadcrumbKey/title.
        $isDetail = false;

        if ($breadcrumbAncestors !== null) {
            // The route key does not encode the parent, so the caller names the ancestors.
            foreach ($breadcrumbAncestors as $ancestor) {
                $items[] = [
                    'name' => $this->translator->translate($ancestor['label']),
                    'item' => $base . $this->urls->route($ancestor['key'], [], $locale),
                ];
            }
        } else {
            // A detail/sub route ('projects.detail', 'blog.post') keeps its list page
            // as the parent crumb; a regular page drops its own last segment, leaving
            // only ancestors to walk.
            $slash = strrpos($key, '/');
            $lastSegment = $slash === false ? $key : substr($key, $slash + 1);
            $dot = strpos($lastSegment, '.');
            $isDetail = $dot !== false;

            if ($isDetail) {
                $ancestorPath = ($slash === false ? '' : substr($key, 0, $slash + 1)) . substr($lastSegment, 0, $dot);
            } else {
                $ancestorPath = $slash === false ? '' : substr($key, 0, $slash);
            }

            if ($ancestorPath !== '') {
                $cumulative = '';
                foreach (explode('/', $ancestorPath) as $segment) {
                    $cumulative = $cumulative === '' ? $segment : $cumulative . '/' . $segment;
                    $items[] = [
                        'name' => $this->translator->translate('navigation.' . str_replace('-', '_', $segment)),
                        'item' => $base . $this->urls->route($cumulative, [], $locale),
                    ];
                }
            }
        }

        // Current page: a detail page prefers its own title; lists/leaves use the key.
        $currentName = ($isDetail && is_array($pageNode) && is_string($pageNode['name'] ?? null))
            ? $pageNode['name']
            : $this->translator->translate($breadcrumbKey);
        $items[] = ['name' => $currentName, 'item' => $canonicalUrl];

        $itemListElement = [];
        foreach ($items as $position => $item) {
            $itemListElement[] = [
                '@type' => 'ListItem',
                'position' => $position + 1,
                'name' => $item['name'],
                'item' => $item['item'],
            ];
        }

        return ['@type' => 'BreadcrumbList', 'itemListElement' => $itemListElement];
    }

    /**
     * Strip control characters from a value bound for an email header, blocking header injection
     * (a crafted name smuggling Bcc via a newline). Bodies are exempt: newlines are content there.
     * Every other taint flows through: the value is safe in a header, not in HTML or SQL.
     *
     * @psalm-flow ($value) -> return
     * @psalm-taint-escape header
     */
    final protected static function headerSafe(string $value): string
    {
        return trim((string) preg_replace('/[\x00-\x1F\x7F]+/', '', $value));
    }

    /**
     * Clamp a meta description to the search-snippet budget (~155 chars), for metas derived from a long
     * on-page summary. Text that fits is returned unchanged; otherwise it is cut on a word boundary,
     * without a dangling connective, and ends in an ellipsis.
     */
    final protected function metaClamp(?string $text, int $max = 155): string
    {
        $text = trim((string) $text);
        if ($text === '' || mb_strlen($text) <= $max) {
            return $text;
        }

        // One character is reserved for the ellipsis.
        $slice = mb_substr($text, 0, $max - 1);
        $space = mb_strrpos($slice, ' ');
        if ($space !== false) {
            $slice = mb_substr($slice, 0, $space);
        }
        $slice = rtrim($slice, " \t\n\r\0\x0B.,;:!?-");

        // Connective words of the four site languages that must not end the cut text.
        $stop = [
            'the', 'a', 'an', 'of', 'to', 'and', 'or', 'for', 'with', 'in', 'on', 'at', 'by', 'from', 'as',
            'le', 'la', 'les', 'un', 'une', 'de', 'des', 'du', 'et', 'ou', 'en', 'dans', 'sur', 'avec', 'pour', 'par',
            'het', 'een', 'van', 'te', 'met', 'voor', 'op', 'aan',
            'der', 'die', 'das', 'ein', 'eine', 'und', 'oder', 'von', 'zu', 'mit', 'im', 'auf',
        ];
        while (($sp = mb_strrpos($slice, ' ')) !== false) {
            $last = mb_strtolower(mb_substr($slice, $sp + 1));
            if (!in_array($last, $stop, true)) {
                break;
            }
            $slice = rtrim(mb_substr($slice, 0, $sp), " \t\n\r\0\x0B.,;:!?-");
        }

        return $slice . '…';
    }

    protected function baseUrl(ServerRequestInterface $request): string
    {
        $uri = $request->getUri();
        $host = $uri->getHost();

        // Local hosts keep the request host so development emits working absolute URLs. Any other
        // host resolves to the canonical origin, so an alias domain pointing at the server never
        // emits self-referential SEO signals and becomes an indexable duplicate.
        if (in_array($host, ['localhost', '127.0.0.1', '::1', '0.0.0.0'], true)) {
            $base = $uri->getScheme() . '://' . $host;
            $port = $uri->getPort();

            if ($port !== null && !in_array($port, [80, 443], true)) {
                $base .= ':' . $port;
            }

            return $base;
        }

        return Contact::ORIGIN;
    }

    final protected function html(string $body, int $status = 200): ResponseInterface
    {
        $response = Response::html($body, $status);

        // A page carrying a session-bound CSRF token belongs to one visitor: no shared cache may ever store it,
        // even when the session already exists and the response sets no cookie.
        return str_contains($body, 'name="_csrf_token"')
            ? $response->withHeader('Cache-Control', 'private, no-store')
            : $response;
    }

    /**
     * Redirect used by short-alias routes that point at the long localized canonical.
     */
    final protected function redirect(string $url, int $status = 301): ResponseInterface
    {
        return Response::redirect($url, $status);
    }

    /**
     * The server-rendered theme: only a `theme` cookie of 'light' opts out of the brand default 'dark'
     * (the OS colour scheme is deliberately not followed). Rendering it server-side makes the theme
     * correct before first paint with no inline script, as the strict CSP requires.
     */
    final protected function theme(ServerRequestInterface $request): string
    {
        /** @var mixed $cookie */
        $cookie = $request->getCookieParams()['theme'] ?? null;

        return $cookie === 'light' ? 'light' : 'dark';
    }

    /**
     * Remember the active locale so a later bare-root visit lands on it.
     */
    final protected function withLocaleCookie(
        ResponseInterface $response,
        string $locale,
        ServerRequestInterface $request,
    ): ResponseInterface {
        // Not HttpOnly: the language switcher rewrites it client-side so an explicit pick wins.
        // It holds only a language tag, so it carries no security sensitivity.
        $cookie = 'locale=' . $locale
            . '; Path=/; Max-Age=' . self::LOCALE_COOKIE_MAX_AGE
            . '; SameSite=Lax';

        if ($request->getUri()->getScheme() === 'https') {
            $cookie .= '; Secure';
        }

        return $response->withAddedHeader('Set-Cookie', $cookie);
    }
}
