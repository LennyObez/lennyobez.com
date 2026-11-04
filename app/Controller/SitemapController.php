<?php

declare(strict_types=1);

namespace App\Controller;

use App\Repository\ArticleRepositoryInterface;
use App\Repository\ClientRepositoryInterface;
use App\Repository\ProjectRepositoryInterface;
use App\Support\Contact;
use App\Support\Deliveries;
use App\Support\CompetitorCatalog;
use App\Support\Disciplines;
use App\Support\ServiceAreas;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Pulsar\Config\I18nConfig;
use Pulsar\Http\Message\Response;
use Pulsar\Http\Method;
use Pulsar\I18n\Locale\LocalizedUrlGenerator;
use Pulsar\Routing\Router;
use Pulsar\Routing\RouterInterface;

use function htmlspecialchars;
use function implode;
use function in_array;
use function is_string;
use function preg_match;
use function rtrim;
use function str_contains;
use function str_starts_with;
use function substr;

use const ENT_QUOTES;
use const ENT_XML1;

/**
 * XML sitemaps in silos: /sitemap.xml indexes one child per world plus `core`, by route-key prefix. Static
 * pages are discovered from the router and detail pages expanded from the repositories, so a new page
 * appears automatically; each <url> carries every hreflang alternate plus x-default.
 */
final readonly class SitemapController
{
    /**
     * Routed names kept out of the sitemap: it must advertise only indexable URLs answering 200, so
     * redirects, noindex pages and the XML endpoints themselves are excluded.
     */
    private const array EXCLUDE = [
        'sitemap.xml', 'status',
        'faq.redirect',
        'quote.redirect',
        // Per-world client and portfolio routes 301 to their world-agnostic equivalents.
        'development/clients', 'photography/clients', 'explore/clients', 'photography/portfolio',
        'development/tech-stack', 'development/uses', 'portfolio',
        // Noindex while empty (thin-content guard); re-add once galleries are published.
        'photography/galleries',
        // Noindex until explore content is published (see ExploreController).
        'explore/portfolio',
        'explore/articles',
        // /feed 301s to /feed.xml but passes every discovery filter.
        'legacy.feed',
    ];

    /** One child sitemap per world plus `core` for every page outside the worlds. */
    private const array SILOS = ['core', 'development', 'photography', 'explore'];

    /** Per-key changefreq/priority overrides; everything else uses a heuristic. */
    private const array TUNING = [
        'home' => ['weekly', '1.0'],
        'blog' => ['weekly', '0.7'],
    ];

    /**
     * Image-sitemap entries per route key: the largest served variant of each original photograph worth
     * surfacing in image search. Licence and credit travel in the embedded IPTC and the ImageObject
     * JSON-LD, since the sitemap-level caption and licence fields are no longer read.
     */
    private const array IMAGES = [
        'home' => [
            '/assets/images/worlds/development-3000.jpg',
            '/assets/images/worlds/photography-3000.jpg',
            '/assets/images/worlds/explore-3000.jpg',
        ],
        'photography' => [
            '/assets/images/photography/overview-1000.jpg',
            '/assets/images/photography/genres/portrait.jpg',
            '/assets/images/photography/genres/corporate.jpg',
            '/assets/images/photography/genres/automobile.jpg',
            '/assets/images/photography/genres/aerial.jpg',
            '/assets/images/photography/genres/animals.jpg',
        ],
        'explore' => [
            '/assets/images/explore/overview-1000.jpg',
            '/assets/images/explore/urban-climbing.jpg',
            '/assets/images/explore/genres/airsoft.jpg',
            '/assets/images/explore/genres/freesolo.jpg',
            '/assets/images/explore/genres/offroad.jpg',
            '/assets/images/explore/genres/parkour.jpg',
            '/assets/images/explore/genres/urbex.jpg',
        ],
        'about' => [
            '/assets/images/about/portrait.jpg',
        ],
    ];

    public function __construct(
        private RouterInterface $router,
        private LocalizedUrlGenerator $urls,
        private I18nConfig $i18n,
        private ClientRepositoryInterface $clients,
        private ProjectRepositoryInterface $projects,
        private ArticleRepositoryInterface $articles,
        private CompetitorCatalog $competitors,
    ) {}

    /** The sitemapindex: one <sitemap> entry per silo child. */
    public function index(ServerRequestInterface $request): ResponseInterface
    {
        $base = $this->baseUrl($request);
        $lines = [
            '<?xml version="1.0" encoding="UTF-8"?>',
            '<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">',
        ];

        foreach (self::SILOS as $silo) {
            $lines[] = '  <sitemap>';
            $lines[] = '    <loc>' . $this->xml($base . '/sitemap-' . $silo . '.xml') . '</loc>';
            $lines[] = '  </sitemap>';
        }

        $lines[] = '</sitemapindex>';

        return $this->xmlResponse($lines);
    }

    /**
     * One silo child (/sitemap-{silo}.xml). The children are static routes, because a mixed literal and
     * parameter segment mis-buckets in the router, so the silo is read from the request path.
     */
    public function silo(ServerRequestInterface $request, string $silo = ''): ResponseInterface
    {
        if ($silo === '' && preg_match('#/sitemap-([a-z]+)\.xml$#', $request->getUri()->getPath(), $m) === 1) {
            $silo = $m[1];
        }

        if (!in_array($silo, self::SILOS, true)) {
            return Response::text("Not Found\n", 404);
        }

        $base = $this->baseUrl($request);
        $lines = [
            '<?xml version="1.0" encoding="UTF-8"?>',
            '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml"'
            . ' xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">',
        ];

        foreach ($this->pages() as $page) {
            if ($page['silo'] !== $silo) {
                continue;
            }

            // Pages whose slug differs per locale carry prebuilt alternates.
            $alternates = $page['alternates'] ?? $this->urls->alternates($page['key'], $page['params']);

            foreach ($this->i18n->supportedLocales as $locale) {
                $loc = $base . ($alternates[$locale] ?? '/');
                $lines[] = '  <url>';
                $lines[] = '    <loc>' . $this->xml($loc) . '</loc>';

                foreach ($alternates as $altLocale => $altPath) {
                    $lines[] = '    <xhtml:link rel="alternate" hreflang="' . $this->xml($altLocale)
                        . '" href="' . $this->xml($base . $altPath) . '"/>';
                }
                $default = $alternates[$this->i18n->defaultLocale] ?? '/';
                $lines[] = '    <xhtml:link rel="alternate" hreflang="x-default" href="' . $this->xml($base . $default) . '"/>';

                if (($page['lastmod'] ?? null) !== null) {
                    $lines[] = '    <lastmod>' . $this->xml($page['lastmod']) . '</lastmod>';
                }
                $lines[] = '    <changefreq>' . $page['changefreq'] . '</changefreq>';
                $lines[] = '    <priority>' . $page['priority'] . '</priority>';

                // Only <image:loc> is read by search engines.
                foreach ($page['images'] ?? [] as $imagePath) {
                    $lines[] = '    <image:image><image:loc>' . $this->xml($base . $imagePath) . '</image:loc></image:image>';
                }

                $lines[] = '  </url>';
            }
        }

        $lines[] = '</urlset>';

        return $this->xmlResponse($lines);
    }

    /**
     * Full page set, each tagged with its silo.
     *
     * @return list<array{key: string, params: array<string, string>, silo: string, changefreq: string, priority: string, lastmod?: ?string, alternates?: array<string, string>, images?: list<string>}>
     */
    private function pages(): array
    {
        $pages = [];

        foreach ($this->staticKeys() as $key) {
            [$cf, $pr] = self::TUNING[$key] ?? $this->heuristic($key);
            $pages[] = ['key' => $key, 'params' => [], 'silo' => $this->siloFor($key), 'changefreq' => $cf, 'priority' => $pr, 'images' => self::IMAGES[$key] ?? []];
        }

        // Case studies have a detail route in the development world only.
        $loc = $this->i18n->defaultLocale;

        foreach ($this->projects->byWorld('development', $loc) as $project) {
            $pages[] = ['key' => 'development/case-studies.detail', 'params' => ['slug' => $project->slug], 'silo' => 'development', 'changefreq' => 'monthly', 'priority' => '0.7', 'lastmod' => $this->dateOnly($project->updatedAt)];
        }
        // Clients are world-agnostic: one canonical page per client.
        foreach ($this->clients->all($loc) as $client) {
            $pages[] = ['key' => 'clients.detail', 'params' => ['slug' => $client->slug], 'silo' => 'core', 'changefreq' => 'monthly', 'priority' => '0.6', 'lastmod' => $this->dateOnly($client->updatedAt)];
        }
        // Every delivered frame is listed: the delivery page is the licence record for those
        // photographs, so image search must discover them through it.
        foreach (Deliveries::ALL as $deliverySlug => $delivery) {
            $images = [];
            foreach (Deliveries::frames($delivery) as $frame) {
                // Every generated frame names its file; a frame without one has no image URL to list.
                if (!is_string($frame['file'] ?? null)) {
                    continue;
                }
                $images[] = $delivery['dir'] . '/' . $frame['file'] . '.jpg';
            }

            $pages[] = ['key' => 'photography/deliveries.detail', 'params' => ['slug' => $deliverySlug], 'silo' => 'photography', 'changefreq' => 'yearly', 'priority' => '0.6', 'lastmod' => $delivery['delivered'], 'images' => $images];
        }
        // One canonical URL per article: its world silo, else /blog/{slug}. Slugs differ per
        // language, so alternates are built from the per-locale slug map.
        $articleWorlds = ['development', 'photography', 'explore'];
        foreach ($this->articles->all($loc) as $article) {
            [$key, $silo, $listingKey] = in_array($article->world, $articleWorlds, true)
                ? [$article->world . '/articles.detail', $article->world, $article->world . '/articles']
                : ['blog.post', 'core', 'blog'];

            $slugByLocale = $this->articles->localeSlugs($article->slug);
            $alternates = [];
            foreach ($this->i18n->supportedLocales as $locale) {
                $alternates[$locale] = $this->urls->route($listingKey, [], $locale)
                    . '/' . ($slugByLocale[$locale] ?? $article->slug);
            }

            $pages[] = ['key' => $key, 'params' => ['slug' => $article->slug], 'silo' => $silo, 'changefreq' => 'monthly', 'priority' => '0.6', 'lastmod' => $this->dateOnly($article->publishedAt), 'alternates' => $alternates];
        }

        // City pages: the slug differs per locale, so alternates are built manually; a new
        // ServiceAreas entry lands in its world's silo automatically.
        foreach (ServiceAreas::ids() as $id) {
            $area = ServiceAreas::find($id);
            if ($area === null) {
                continue;
            }

            $alternates = [];
            foreach ($this->i18n->supportedLocales as $locale) {
                $alternates[$locale] = $this->urls->route($area['world'] . '/services', [], $locale)
                    . '/' . ServiceAreas::slug($id, $locale);
            }

            $pages[] = [
                'key' => $area['world'] . '/services.area',
                'params' => [],
                'silo' => $this->siloFor($area['world'] . '/services.area'),
                'changefreq' => 'monthly',
                'priority' => '0.7',
                'alternates' => $alternates,
            ];
        }

        // Published disciplines only: a held one is noindex (Disciplines is the shared source of
        // truth). Slugs differ per locale, so alternates are built manually.
        foreach (Disciplines::published() as $id) {
            $alternates = [];
            foreach ($this->i18n->supportedLocales as $locale) {
                $alternates[$locale] = $this->urls->route('explore/disciplines', [], $locale)
                    . '/' . Disciplines::slug($id, $locale);
            }

            $pages[] = [
                'key' => 'explore/disciplines.detail',
                'params' => [],
                'silo' => 'explore',
                'changefreq' => 'monthly',
                'priority' => '0.6',
                'alternates' => $alternates,
            ];
        }

        // Comparison pages: localized development prefix, the constant /alternatives segment and
        // a per-locale slug, so alternates are built manually.
        foreach ($this->competitors->ids() as $id) {
            $alternates = [];
            foreach ($this->i18n->supportedLocales as $locale) {
                $alternates[$locale] = $this->urls->route('development', [], $locale)
                    . '/alternatives/' . $this->competitors->slug($id, $locale);
            }

            $pages[] = [
                'key' => 'development/alternatives',
                'params' => [],
                'silo' => 'development',
                'changefreq' => 'monthly',
                'priority' => '0.6',
                'alternates' => $alternates,
            ];
        }

        return $pages;
    }

    /**
     * The world whose prefix the key carries, else core. The route name `quote` lives at
     * /development/plans, so it is pinned to the development silo.
     */
    private function siloFor(string $key): string
    {
        if ($key === 'quote') {
            return 'development';
        }

        foreach (self::SILOS as $silo) {
            if ($silo === 'core') {
                continue;
            }
            if ($key === $silo || str_starts_with($key, $silo . '/')) {
                return $silo;
            }
        }

        return 'core';
    }

    /**
     * Indexable static route keys discovered from the router: GET, named, no
     * `{param}`, not framework-internal (`/_…`), not a file path, not excluded.
     *
     * @return list<string>
     */
    private function staticKeys(): array
    {
        if (!$this->router instanceof Router) {
            return [];
        }

        $keys = [];
        foreach ($this->router->routes() as $route) {
            $name = $route->name;
            if ($name === null || in_array($name, self::EXCLUDE, true)) {
                continue;
            }
            if (!in_array(Method::GET, $route->methods, true)) {
                continue;
            }
            if (str_contains($route->path, '{') || str_starts_with($route->path, '/_') || str_contains($route->path, '.')) {
                continue;
            }
            if (!in_array($name, $keys, true)) {
                $keys[] = $name;
            }
        }

        return $keys;
    }

    /**
     * Changefreq/priority by depth when no explicit tuning is set.
     *
     * @return array{0: string, 1: string}
     */
    private function heuristic(string $key): array
    {
        if (!str_contains($key, '/')) {
            return ['weekly', '0.8'];
        }

        return ['monthly', '0.6'];
    }

    /** @param list<string> $lines */
    private function xmlResponse(array $lines): ResponseInterface
    {
        return Response::text(implode("\n", $lines) . "\n")
            ->withHeader('Content-Type', 'application/xml; charset=UTF-8');
    }

    private function xml(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_XML1, 'UTF-8');
    }

    /**
     * Reduce a stored timestamp to a W3C sitemap date. An unset date stays null, so <lastmod> is omitted
     * rather than invented.
     */
    private function dateOnly(?string $timestamp): ?string
    {
        if ($timestamp === null || $timestamp === '') {
            return null;
        }

        return substr($timestamp, 0, 10);
    }

    private function baseUrl(ServerRequestInterface $request): string
    {
        $uri = $request->getUri();
        $host = $uri->getHost();

        // Any non-local host consolidates on the canonical origin, so an alias domain never
        // advertises duplicate URLs; local hosts keep the request host.
        if (in_array($host, ['localhost', '127.0.0.1', '::1', '0.0.0.0'], true)) {
            $base = $uri->getScheme() . '://' . $host;
            $port = $uri->getPort();

            if ($port !== null && $port !== 80 && $port !== 443) {
                $base .= ':' . $port;
            }

            return rtrim($base, '/');
        }

        return Contact::ORIGIN;
    }
}
