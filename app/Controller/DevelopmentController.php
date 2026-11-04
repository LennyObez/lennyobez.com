<?php

declare(strict_types=1);

namespace App\Controller;

use App\Support\CompetitorCatalog;
use App\Support\Experience;
use App\Repository\ArticleRepositoryInterface;
use App\Repository\OssRepositoryInterface;
use App\Repository\ProjectRepositoryInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Pulsar\Config\I18nConfig;
use Pulsar\I18n\Locale\LocalizedUrlGenerator;
use Pulsar\I18n\TranslatorInterface;
use Pulsar\View\Engine\TemplateEngineInterface;

/**
 * Development world: section landing / overview. Collection data (projects,
 * open source, contributions, articles) is hydrated from the database via the
 * injected repositories; editorial chrome stays multilingual via @t. No CMS.
 */
final readonly class DevelopmentController extends PageController
{
    public function __construct(
        TemplateEngineInterface $view,
        LocalizedUrlGenerator $urls,
        TranslatorInterface $translator,
        I18nConfig $i18n,
        private ProjectRepositoryInterface $projects,
        private OssRepositoryInterface $oss,
        private ArticleRepositoryInterface $articles,
        private CompetitorCatalog $competitors,
    ) {
        parent::__construct($view, $urls, $translator, $i18n);
    }

    public function index(ServerRequestInterface $request): ResponseInterface
    {
        $html = $this->view->render('theme.development.index', $this->pageData($request, 'development', [
            'section' => 'development',
            'metaTitle' => $this->translator->translate('seo.title_development', ['years' => Experience::years()]),
            'metaDescription' => $this->translator->translate('seo.development'),
            'ogType' => 'website',
            'ogImage' => '/assets/og/development.png',
            'scripts' => ['/assets/spectilt.min.js', '/assets/parallax.min.js', '/assets/entry-hub-path.min.js'],
            'styles' => ['/assets/home.min.css', '/assets/entry-hub-path.min.css'],
            'featured' => $this->featuredCaseStudies($this->locale($request)),
            'sectionBar' => [
                'world' => 'navigation.development',
                'tagline' => 'sectionbar.dev_index',
                'links' => [
                    ['label' => 'development.secnav_trusted', 'href' => '#trust'],
                    ['label' => 'development.secnav_capability', 'href' => '#services'],
                    ['label' => 'development.secnav_work', 'href' => '#projects'],
                    ['label' => 'development.secnav_next', 'href' => '#stack'],
                ],
            ],
        ], breadcrumbKey: 'navigation.development', pageNode: [
            '@type' => 'CollectionPage',
            'name' => $this->translator->translate('seo.h1_development'),
            'description' => 'Eleven years building for the web: Belgian national election platforms, enterprise clients from BNP Paribas Fortis to FN Herstal, and the Pulsar PHP framework.',
            'primaryImageOfPage' => $this->baseUrl($request) . '/assets/og/development.png',
            'significantLink' => [
                $this->baseUrl($request) . $this->urls->route('development/case-studies', [], $this->locale($request)),
                $this->baseUrl($request) . $this->urls->route('development/services', [], $this->locale($request)),
                // development/stack, not the retired development/tech-stack: that key
                // is a 301 now, and significantLink is a structural hint about which
                // sub-pages matter. Pointing it at a redirect wastes the signal.
                $this->baseUrl($request) . $this->urls->route('development/stack', [], $this->locale($request)),
            ],
        ]));

        return $this->html($html);
    }

    /**
     * The flagship projects of the Development overview, in display order, as view-model rows.
     * The country badge is set here because the clients table has no country column; the live
     * badge and domain derive from the project URL.
     *
     * @return list<array{slug:string,name:string,excerpt:?string,domain:?string,online:bool,country:string,technologies:list<string>}>
     */
    private function featuredCaseStudies(string $locale): array
    {
        // Hand-picked, not driven by projects.is_featured: this tier is editorial.
        // The two election platforms lead because they are the strongest proof of
        // scale and stakes; the eTeamsys-era sites follow.
        $curated = [
            'site-gebel' => 'BE',
            'site-iwc-procurations' => 'BE',
            'site-caralliance' => 'BE',
            'mid-finance' => 'BE',
        ];

        $rows = [];
        foreach ($curated as $slug => $country) {
            $project = $this->projects->find($slug, $locale);
            if ($project === null) {
                continue;
            }

            $url = $project->url;
            $online = $url !== null && $url !== '';
            $domain = $online ? preg_replace('~^https?://(www\.)?~', '', rtrim((string) $url, '/')) : null;
            // Suppress the small domain line when it merely repeats the title (e.g. gebel.be).
            if ($domain !== null && strcasecmp($domain, $project->name) === 0) {
                $domain = null;
            }

            $rows[] = [
                'slug' => $project->slug,
                'name' => $project->name,
                'excerpt' => $project->excerpt,
                'domain' => $domain,
                'online' => $online,
                'country' => $country,
                'technologies' => $project->technologies,
                // Project shot, else the client's logo mark on the white --logo tile.
                'thumb' => $project->image ?? $project->clientLogo,
            ];
        }

        return $rows;
    }

    /**
     * "Further reading" internal links: the national pillar, city pages and chosen articles, every URL localized.
     * `$withAlternatives` adds the comparison pages, which need an internal parent to be crawled and ranked.
     *
     * @param list<string> $cityIds
     * @param array<string, string> $articles base slug => label i18n key
     * @return array{belgiumHref: ?string, cities: list<array{city: string, href: string}>, articles: list<array{href: string, labelKey: string}>, alternatives: list<array{name: string, href: string}>}
     */
    private function furtherReading(string $locale, array $cityIds, array $articles, bool $withPillar = true, bool $withAlternatives = false): array
    {
        $servicesPrefix = $this->urls->route('development/services', [], $locale);
        $cities = [];
        foreach ($cityIds as $id) {
            $cities[] = [
                'city' => \App\Support\ServiceAreas::cityName($id, $locale),
                'href' => $servicesPrefix . '/' . \App\Support\ServiceAreas::slug($id, $locale),
            ];
        }

        // Article slugs differ per locale (article_translations.slug); resolve the
        // requested locale's own slug so the link lands on 200 directly rather than
        // 301ing from the base slug.
        $articlesBase = $this->urls->route('development/articles', [], $locale);
        $links = [];
        foreach ($articles as $baseSlug => $labelKey) {
            $article = $this->articles->find($baseSlug, $locale);
            $links[] = ['href' => $articlesBase . '/' . ($article->slug ?? $baseSlug), 'labelKey' => $labelKey];
        }

        // /alternatives is a CONSTANT segment (the route path is
        // /development/alternatives/{slug}); only the competitor slug is localized,
        // exactly as competitorAlt() builds its own canonical.
        $alternatives = [];
        if ($withAlternatives) {
            $devPrefix = $this->urls->route('development', [], $locale);
            foreach ($this->competitors->ids() as $id) {
                $alternatives[] = [
                    'name' => $this->competitors->name($id),
                    'href' => $devPrefix . '/alternatives/' . $this->competitors->slug($id, $locale),
                ];
            }
        }

        return [
            'belgiumHref' => $withPillar ? $this->urls->route('development/belgium', [], $locale) : null,
            'cities' => $cities,
            'articles' => $links,
            'alternatives' => $alternatives,
        ];
    }

    public function services(ServerRequestInterface $request): ResponseInterface
    {
        $locale = $this->locale($request);

        // Local-SEO satellite pages of THIS world, linked from a small "service
        // areas" block. URL = localized /development/services prefix + the city's
        // per-locale slug (the slug differs per locale, so no @route can build it).
        $servicesPrefix = $this->urls->route('development/services', [], $locale);
        $serviceAreaLinks = [];
        foreach (\App\Support\ServiceAreas::ids() as $id) {
            $area = \App\Support\ServiceAreas::find($id);
            if ($area === null || $area['world'] !== 'development') {
                continue;
            }
            $content = \App\Support\ServiceAreas::content($id, $locale);
            $serviceAreaLinks[] = [
                'href' => $servicesPrefix . '/' . \App\Support\ServiceAreas::slug($id, $locale),
                'name' => $content['h1'],
                'city' => $content['city'],
            ];
        }

        return $this->html($this->view->render('theme.development.services', $this->pageData($request, 'development/services', [
            'section' => 'development',
            'metaTitle' => $this->translator->translate('seo.title_dev_services'),
            'metaDescription' => $this->translator->translate('seo.dev_services'),
            'ogType' => 'website',
            'ogImage' => '/assets/og/development.png',
            'scripts' => ['/assets/spotlight.min.js'],
            'serviceAreaLinks' => $serviceAreaLinks,
            'serviceAreasUrl' => $this->urls->route('service-areas', [], $locale),
            // The city satellites + national pillar already have their own block on
            // this page, so "further reading" here surfaces only the two money-page
            // articles (cost, rebuild-vs-new) that answer the next likely question.
            'furtherReading' => $this->furtherReading($locale, [], [
                'combien-coute-un-site-internet-belgique' => 'development.read_cost',
                'refonte-ou-nouveau-site' => 'development.read_refonte',
            ], withPillar: false, withAlternatives: true),
            'sectionBar' => ['world' => 'navigation.development', 'tagline' => 'sectionbar.dev_services', 'links' => $this->worldSectionLinks('development', $locale)],
            'faq' => \App\Support\Faq::items($this->translator, 'dev'),
            'faqHeading' => $this->translator->translate('faq.heading'),
            'faqJsonLd' => \App\Support\Faq::jsonLd($this->translator, 'dev'),
        ], breadcrumbKey: 'navigation.services', pageNode: [
            '@type' => 'Service',
            'name' => $this->translator->translate('seo.h1_dev_services'),
            'serviceType' => 'Web development',
            'provider' => ['@id' => $this->baseUrl($request) . '/#org'],
            'areaServed' => [
                ['@type' => 'City', 'name' => 'Huy'],
                ['@type' => 'City', 'name' => 'Liège'],
                ['@type' => 'City', 'name' => 'Namur'],
                ['@type' => 'City', 'name' => 'Brussels'],
                ['@type' => 'AdministrativeArea', 'name' => 'Wallonia'],
                ['@type' => 'Country', 'name' => 'Belgium'],
                ['@type' => 'Country', 'name' => 'Luxembourg'],
                ['@type' => 'Country', 'name' => 'France'],
                ['@type' => 'Country', 'name' => 'Netherlands'],
                ['@type' => 'Country', 'name' => 'Germany'],
            ],
        ])));
    }

    /**
     * Local-SEO city page. The slug resolves against any locale's slug and 404s only when no city
     * owns it. Canonical and hreflang are built by hand: the params-based localized URL would reuse
     * the request slug in every locale.
     */
    public function serviceArea(ServerRequestInterface $request, string $slug = ''): ResponseInterface
    {
        $id = \App\Support\ServiceAreas::resolveId($slug, 'development');

        // Retired slug (e.g. webontwikkelaar-huy -> -hoei): 301 to the canonical localized
        // URL instead of 404ing an indexed address.
        if ($id === null && isset(\App\Support\ServiceAreas::LEGACY_CITY_SLUGS[$slug])) {
            $legacyId = \App\Support\ServiceAreas::LEGACY_CITY_SLUGS[$slug];
            $target = $this->urls->route('development/services', [], $this->locale($request))
                . '/' . \App\Support\ServiceAreas::slug($legacyId, $this->locale($request));

            return $this->redirect($target, 301);
        }

        if ($id === null) {
            return $this->html($this->view->render('errors.404', ['status' => 404, 'statusPhrase' => 'Not Found']), 404);
        }

        $locale = $this->locale($request);
        $base = $this->baseUrl($request);
        $area = \App\Support\ServiceAreas::content($id, $locale);

        // Per-locale URLs from the localized /development/services prefix + that
        // locale's slug, used for canonical, hreflang and the language switcher.
        $localeUrls = [];
        foreach ($this->i18n->supportedLocales as $loc) {
            $localeUrls[$loc] = $this->urls->route('development/services', [], $loc)
                . '/' . \App\Support\ServiceAreas::slug($id, $loc);
        }
        $seo = $this->seoExplicit($request, $localeUrls[$locale], $localeUrls);

        // Inter-city internal links to the other development cities (maillage).
        $servicesPrefix = $this->urls->route('development/services', [], $locale);
        $neighbors = array_map(
            // Localized exonyms in the zones band (Luik, Brüssel…), not the
            // canonical French names.
            fn (array $s): array => ['city' => \App\Support\ServiceAreas::cityName($s['id'], $locale), 'href' => $servicesPrefix . '/' . $s['slug']],
            \App\Support\ServiceAreas::siblings($id, $locale),
        );

        // Client references resolve here to their localized URL and one-liner, so the template
        // renders plain strings only.
        $cityLabels = \App\Support\ServiceAreas::cityLabels($locale);
        $cityMeta = \App\Support\ServiceAreas::cityMeta($id, $locale);
        if ($cityMeta !== null) {
            // Nearby towns read better alphabetically.
            sort($cityMeta['nearby']);
            $cityMeta['clients'] = array_map(
                fn (array $client): array => [
                    'name' => $client['name'],
                    'place' => $client['place'],
                    'what' => $client['what'][$locale] ?? $client['what']['en'],
                    'chip' => $client['chip'],
                    'href' => $this->urls->route($client['route']['name'], ['slug' => $client['route']['slug']], $locale),
                ],
                $cityMeta['clients'],
            );
            // Alphabetical, like the nearby towns.
            usort($cityMeta['clients'], static fn (array $a, array $b): int => strcasecmp($a['name'], $b['name']));
            // Local client reviews: quote texts live in the shared `testimonials`
            // catalog (same ids as the wall), authorship metadata in ServiceAreas.
            $cityMeta['reviews'] = array_map(
                fn (array $review): array => [
                    'text' => $this->translator->translate('testimonials.' . $review['id']),
                    'author' => $review['author'],
                    'org' => $review['org'],
                    'place' => $review['place'],
                ],
                $cityMeta['reviews'],
            );
        }

        $pageNode = [
            '@type' => 'Service',
            'serviceType' => 'Web development',
            'name' => $area['h1'],
            'areaServed' => ['@type' => 'City', 'name' => $area['city']],
            'provider' => ['@id' => $base . '/#org'],
        ];

        $data = $this->pageData($request, 'development/services.area', [
            'section' => 'development',
            'pageTitle' => $area['h1'], 'titleContext' => 'navigation.services',
            'metaDescription' => $area['meta'],
            'ogType' => 'website',
            // Per-city social card when one exists, else the world card.
            'ogImage' => is_file(public_path('assets/og/sa_' . $id . '.' . $locale . '.png'))
                ? '/assets/og/sa_' . $id . '.' . $locale . '.png'
                : '/assets/og/development.png',
            'scripts' => ['/assets/spotlight.min.js'],
            'styles' => ['/assets/local-seo.min.css'],
            'area' => $area,
            'neighbors' => $neighbors,
            'cityMeta' => $cityMeta,
            'cityLabels' => $cityLabels,
            'cityName' => \App\Support\ServiceAreas::cityName($id, $locale),
            'serviceAreasUrl' => $this->urls->route('service-areas', [], $locale),
            'servicesUrl' => $this->urls->route('development/services', [], $locale),
            // Cost article only: the city pages are the widest indexed surface, so they lend the
            // pricing guide its internal-link weight. Cities and pillar already have their own band
            // here; repeating them would dilute the one link that counts.
            'furtherReading' => $this->furtherReading($locale, [], [
                'combien-coute-un-site-internet-belgique' => 'development.read_cost',
            ], withPillar: false),
            'sectionBar' => ['world' => 'navigation.development', 'tagline' => 'sectionbar.dev_services', 'links' => $this->worldSectionLinks('development', $locale)],
        ], params: ['slug' => $slug], breadcrumbKey: 'navigation.services', pageNode: $pageNode);

        // Replace the auto (params-based) SEO + JSON-LD with the manual per-locale
        // bundle so the canonical, alternates and structured data all use the
        // correct localized slug for each language.
        $data = [...$data, ...$seo];
        $data['jsonLd'] = $this->structuredData($request, 'development/services.area', $seo['canonicalUrl'], 'navigation.services', $pageNode);

        return $this->html($this->view->render('theme.development.service-area', $data));
    }

    /**
     * Comparison page /development/alternatives/{slug}: the slug of any locale resolves, and canonical and
     * hreflang are built from each locale's own slug. Every competitor value is a dated, sourced fact or the
     * neutral "not published" state (Belgian comparative advertising rules); unknown slugs are 404.
     */
    public function competitorAlt(ServerRequestInterface $request, string $slug = ''): ResponseInterface
    {
        $id = $this->competitors->resolveId($slug);
        $locale = $this->locale($request);

        if ($id === null) {
            return $this->html($this->view->render('errors.404', ['status' => 404, 'statusPhrase' => 'Not Found']), 404);
        }

        $base = $this->baseUrl($request);

        // The slug differs per locale, so canonical, hreflang and the language switcher are built by hand.
        $localeUrls = [];
        foreach ($this->i18n->supportedLocales as $loc) {
            $localeUrls[$loc] = $this->urls->route('development', [], $loc)
                . '/alternatives/' . $this->competitors->slug($id, $loc);
        }
        $seo = $this->seoExplicit($request, $localeUrls[$locale], $localeUrls);

        $comp = $this->competitors->viewModel($this->translator, $id, $locale);

        // Three verifiable references, identical on every comparison page.
        $caseBase = $this->urls->route('development/case-studies', [], $locale);
        $proofs = [
            [
                'no' => '01', 'name' => 'gebel.be',
                'client' => $this->translator->translate('competitors.proof_gebel_client'),
                'metric' => $this->translator->translate('competitors.proof_gebel_metric'),
                'href' => $caseBase . '/site-gebel',
            ],
            [
                'no' => '02', 'name' => 'YnnovaSport',
                'client' => $this->translator->translate('competitors.proof_ynnova_client'),
                'metric' => $this->translator->translate('competitors.proof_ynnova_metric'),
                'href' => $this->urls->route('clients.detail', ['slug' => 'ynnovasports'], $locale),
            ],
            [
                'no' => '03', 'name' => 'Naturhome',
                'client' => $this->translator->translate('competitors.proof_naturhome_client'),
                'metric' => $this->translator->translate('competitors.proof_naturhome_metric'),
                'href' => $caseBase . '/naturhome',
            ],
        ];

        // A consented client review that speaks to one of the compared criteria.
        $clientQuote = \App\Support\Testimonials::forClient($this->translator, 'spookyso')[0] ?? null;

        $pageNode = [
            '@type' => 'WebPage',
            'name' => $comp['h1'],
            'about' => ['@id' => $base . '/#lenny'],
        ];

        // The breadcrumb leaf is the competitor name (translate() returns a missing key as is).
        $data = $this->pageData($request, 'development/alternatives', [
            'section' => 'development',
            'metaTitle' => $comp['meta_title'],
            'metaDescription' => $comp['meta_desc'],
            'ogType' => 'website',
            // The competitor's own social card lives with its private entry; the section card otherwise.
            'ogImage' => $this->competitors->cardPath($id, $locale) !== null
                ? '/media/competitors/competitor_' . $id . '.' . $locale . '.png'
                : '/assets/og/development.png',
            'scripts' => ['/assets/spotlight.min.js'],
            'styles' => ['/assets/competitor-alt.min.css'],
            'comp' => $comp,
            'proofs' => $proofs,
            'clientQuote' => $clientQuote,
            'quoteUrl' => $this->urls->route('quote', [], $locale),
            'contactUrl' => $this->urls->route('contact', [], $locale),
            'casesUrl' => $caseBase,
            'faq' => $comp['faq'],
            'faqHeading' => $this->translator->translate('competitors.faq_h2'),
            'sectionBar' => ['world' => 'navigation.development', 'tagline' => 'sectionbar.dev_services', 'links' => $this->worldSectionLinks('development', $locale)],
        ], params: ['slug' => $slug], breadcrumbKey: $this->competitors->name($id), pageNode: $pageNode);

        // The hand-built SEO bundle replaces the params-based one, so every locale uses its own slug.
        $data = [...$data, ...$seo];
        $data['jsonLd'] = $this->structuredData($request, 'development/alternatives', $seo['canonicalUrl'], $this->competitors->name($id), $pageNode);

        return $this->html($this->view->render('theme.development.competitor-alt', $data));
    }

    public function migration(ServerRequestInterface $request): ResponseInterface
    {
        return $this->html($this->view->render('theme.development.migration', $this->pageData($request, 'development/migration', [
            'section' => 'development',
            'metaTitle' => $this->translator->translate('seo.title_dev_migration'),
            'metaDescription' => $this->translator->translate('seo.dev_migration'),
            'ogType' => 'website',
            'ogImage' => '/assets/og/development.png',
            'scripts' => ['/assets/spotlight.min.js'],
            // Cost sits next to refonte here on purpose: a visitor weighing the
            // free migration is asking "what would a new site cost me" in the same
            // breath.
            'furtherReading' => $this->furtherReading($this->locale($request), ['huy', 'liege'], [
                'combien-coute-un-site-internet-belgique' => 'development.read_cost',
                'refonte-ou-nouveau-site' => 'development.read_refonte',
            ]),
            'sectionBar' => ['world' => 'navigation.development', 'tagline' => 'sectionbar.dev_migration', 'links' => $this->worldSectionLinks('development', $this->locale($request))],
        ], breadcrumbKey: 'navigation.migration', pageNode: [
            '@type' => 'Service',
            'name' => $this->translator->translate('seo.h1_dev_migration'),
            'provider' => ['@id' => $this->baseUrl($request) . '/#org'],
        ])));
    }

    /**
     * National pillar page: silo head for country-level queries, linking down to the city pages and
     * the money pages. Copy lives in the `belgium` catalog, the FAQ in the shared `faq` catalog.
     */
    public function belgium(ServerRequestInterface $request): ResponseInterface
    {
        $locale = $this->locale($request);
        $servicesPrefix = $this->urls->route('development/services', [], $locale);

        // The 12 development city satellites, alphabetical, localized exonyms.
        $cities = [];
        foreach (\App\Support\ServiceAreas::ids() as $id) {
            $area = \App\Support\ServiceAreas::find($id);
            if (($area['world'] ?? null) !== 'development') {
                continue;
            }
            $cities[] = [
                'city' => \App\Support\ServiceAreas::cityName($id, $locale),
                'href' => $servicesPrefix . '/' . \App\Support\ServiceAreas::slug($id, $locale),
            ];
        }
        usort($cities, static fn (array $a, array $b): int => strcasecmp($a['city'], $b['city']));

        // Three flagship studies as proof rows (national scale, then two recent local builds),
        // reusing the city-page one-liners.
        $caseBase = $this->urls->route('development/case-studies', [], $locale);
        $pillarCases = [
            ['name' => 'GEBEL', 'place' => 'Grâce-Hollogne', 'what' => $this->translator->translate('belgium.case_gebel'), 'chip' => 'Laravel', 'href' => $caseBase . '/site-gebel'],
            ['name' => 'SpookySo', 'place' => 'Andenne', 'what' => $this->translator->translate('belgium.case_spookyso'), 'chip' => 'Pulsar', 'href' => $caseBase . '/site-spookyso'],
            ['name' => 'JCR BioEnergy', 'place' => 'Grivegnée', 'what' => $this->translator->translate('belgium.case_jcr'), 'chip' => 'Pulsar', 'href' => $caseBase . '/site-jcr-bioenergy'],
        ];

        return $this->html($this->view->render('theme.development.belgium', $this->pageData($request, 'development/belgium', [
            'section' => 'development',
            'metaTitle' => $this->translator->translate('seo.title_dev_belgium'),
            'metaDescription' => $this->translator->translate('seo.dev_belgium'),
            'ogType' => 'website',
            'ogImage' => '/assets/og/development.png',
            'scripts' => ['/assets/spotlight.min.js'],
            'styles' => ['/assets/local-seo.min.css'],
            'cities' => $cities,
            'pillarCases' => $pillarCases,
            'pillarQuote' => \App\Support\Testimonials::forClient($this->translator, 'jcr-bioenergy')[0] ?? null,
            'faq' => \App\Support\Faq::items($this->translator, 'belgium'),
            'faqHeading' => $this->translator->translate('faq.heading'),
            'faqJsonLd' => \App\Support\Faq::jsonLd($this->translator, 'belgium'),
            // The pillar answers "who builds websites in Belgium"; the pricing
            // guide answers the immediate follow-up. Article only: this page IS
            // the pillar and already lists every city satellite above.
            'furtherReading' => $this->furtherReading($locale, [], [
                'combien-coute-un-site-internet-belgique' => 'development.read_cost',
            ], withPillar: false),
            'sectionBar' => ['world' => 'navigation.development', 'tagline' => 'sectionbar.dev_services', 'links' => $this->worldSectionLinks('development', $locale)],
        ], breadcrumbKey: 'navigation.services', pageNode: [
            '@type' => 'Service',
            'serviceType' => 'Web development',
            'name' => $this->translator->translate('seo.h1_dev_belgium'),
            'areaServed' => ['@type' => 'Country', 'name' => 'Belgium'],
            'provider' => ['@id' => $this->baseUrl($request) . '/#org'],
        ])));
    }

    public function support(ServerRequestInterface $request): ResponseInterface
    {
        return $this->html($this->view->render('theme.development.support', $this->pageData($request, 'development/support', [
            'section' => 'development',
            'metaTitle' => $this->translator->translate('seo.title_dev_support'),
            'metaDescription' => $this->translator->translate('seo.dev_support'),
            'ogType' => 'website',
            'ogImage' => '/assets/og/development.png',
            'scripts' => ['/assets/spotlight.min.js'],
            'furtherReading' => $this->furtherReading($this->locale($request), ['huy', 'liege'], ['site-en-panne-que-faire' => 'development.read_panne']),
            'sectionBar' => ['world' => 'navigation.development', 'tagline' => 'sectionbar.dev_support', 'links' => $this->worldSectionLinks('development', $this->locale($request))],
        ], breadcrumbKey: 'navigation.support', pageNode: [
            '@type' => 'Service',
            'name' => $this->translator->translate('seo.h1_dev_support'),
            'provider' => ['@id' => $this->baseUrl($request) . '/#org'],
        ])));
    }

    public function stack(ServerRequestInterface $request): ResponseInterface
    {
        return $this->html($this->view->render('theme.development.stack', $this->pageData($request, 'development/stack', [
            'section' => 'development',
            'metaTitle' => $this->translator->translate('seo.title_dev_stack'),
            'metaDescription' => $this->translator->translate('seo.dev_stack'),
            'ogType' => 'website',
            'ogImage' => '/assets/og/development.png',
            'scripts' => ['/assets/spotlight.min.js'],
            'furtherReading' => $this->furtherReading($this->locale($request), ['huy', 'liege', 'namur'], ['outils-developpeur-web-2026' => 'development.read_tools']),
            'sectionBar' => ['world' => 'navigation.development', 'tagline' => 'sectionbar.dev_stack', 'links' => $this->worldSectionLinks('development', $this->locale($request))],
        ], breadcrumbKey: 'navigation.stack', pageNode: ['@type' => 'WebPage', 'name' => $this->translator->translate('seo.h1_dev_stack')])));
    }

    public function techStack(ServerRequestInterface $request): ResponseInterface
    {
        // Merged into the unified Stack & tools page: 301 to the canonical /development/stack.
        return $this->redirect($this->urls->route('development/stack', [], $this->locale($request)), 301);
    }

    public function uses(ServerRequestInterface $request): ResponseInterface
    {
        // Merged into the unified Stack & tools page: 301 to the canonical /development/stack.
        return $this->redirect($this->urls->route('development/stack', [], $this->locale($request)), 301);
    }

    public function projects(ServerRequestInterface $request): ResponseInterface
    {
        $locale = $this->locale($request);
        $all = $this->projects->byWorld('development', $locale);

        // Two-register index: a featured tier of flagship case cards above the
        // dense archive grouped by family. One filter row (screens.js) drives
        // both registers; all counters below are the JS-off server defaults.
        $featured = $this->indexFeatured($all, $locale);
        $families = $this->indexFamilies($all, array_column($featured, 'slug'), count($featured));

        return $this->html($this->view->render('theme.development.projects', $this->pageData($request, 'development/case-studies', [
            'section' => 'development',
            'metaTitle' => $this->translator->translate('seo.title_dev_projects'),
            'metaDescription' => $this->translator->translate('seo.dev_projects'),
            'ogType' => 'website',
            'ogImage' => '/assets/og/development.png',
            'styles' => ['/assets/projects-index.min.css'],
            'scripts' => ['/assets/spotlight.min.js'],
            'sectionBar' => ['world' => 'navigation.development', 'tagline' => 'sectionbar.dev_projects', 'links' => $this->worldSectionLinks('development', $locale)],
            'projects' => $all,
            'featured' => $featured,
            'families' => $families,
            'idxTotal' => count($all),
            'idxFeatured' => str_pad((string) count($featured), 2, '0', STR_PAD_LEFT),
            'idxArchive' => str_pad((string) (count($all) - count($featured)), 2, '0', STR_PAD_LEFT),
        ], indexKeys: ['projects'], breadcrumbKey: 'navigation.case_studies', pageNode: [
            '@type' => 'CollectionPage',
            'name' => $this->translator->translate('seo.h1_dev_projects'),
            'about' => ['@id' => $this->baseUrl($request) . '/#lenny'],
        ])));
    }

    /**
     * Featured register: curated flagships in display order. A project qualifies through a verified
     * statistic from its project_facts rows, or as a flagship without one. The list row supplies
     * excerpt, tags and logo; find() supplies the tech chips.
     *
     * @param list<\App\Domain\Project> $all
     * @return list<array{no: string, slug: string, name: string, excerpt: ?string,
     *     logo: ?string, online: bool, tags: string, technologies: list<string>,
     *     lead: bool, sectorKey: string, metricValueKey: ?string, metricCaptionKey: ?string}>
     */
    private function indexFeatured(array $all, string $locale): array
    {
        $curated = [
            'site-gebel' => [
                'sector' => 'development.projidx_sector_gebel',
                'lead' => true,
                'metricValue' => 'development.projidx_gebel_metric_val',
                'metricCaption' => 'development.projidx_gebel_metric_cap',
            ],
            'naturhome' => [
                'sector' => 'development.projidx_sector_naturhome',
                'metricValue' => 'development.projidx_naturhome_metric_val',
                'metricCaption' => 'development.projidx_naturhome_metric_cap',
            ],
            'mid-finance' => ['sector' => 'development.projidx_sector_midfinance'],
            'rives-ardentes' => [
                'sector' => 'development.projidx_sector_rives',
                'metricValue' => 'development.projidx_rives_metric_val',
                'metricCaption' => 'development.projidx_rives_metric_cap',
            ],
        ];

        $bySlug = [];
        foreach ($all as $project) {
            $bySlug[$project->slug] = $project;
        }

        $rows = [];
        $no = 0;
        foreach ($curated as $slug => $card) {
            $listed = $bySlug[$slug] ?? null;
            if ($listed === null) {
                continue;
            }
            $full = $this->projects->find($slug, $locale);

            $rows[] = [
                'no' => str_pad((string) ++$no, 2, '0', STR_PAD_LEFT),
                'slug' => $slug,
                'name' => $listed->name,
                'excerpt' => $listed->excerpt,
                // Project shot, else the client's logo mark on the white tile.
                'logo' => $listed->image ?? $listed->clientLogo,
                'online' => $listed->url !== null && $listed->url !== '',
                'tags' => $listed->tags ?? '',
                'technologies' => array_slice($full->technologies ?? [], 0, 3),
                'lead' => $card['lead'] ?? false,
                'sectorKey' => $card['sector'],
                'metricValueKey' => $card['metricValue'] ?? null,
                'metricCaptionKey' => $card['metricCaption'] ?? null,
            ];
        }

        return $rows;
    }

    /**
     * Archive register: the non-featured projects grouped by family, numbered on from the featured
     * cards so the page reads as one index. The stack chip comes from the stack tag because list
     * rows do not eager-load the tech pivot.
     *
     * @param list<\App\Domain\Project> $all
     * @param list<string> $exclude Featured slugs already shown above.
     * @return list<array{labelKey: string, count: string, rows: list<array{no: string,
     *     slug: string, name: string, client: string, tags: string, chip: ?string, online: bool}>}>
     */
    private function indexFamilies(array $all, array $exclude, int $startAt): array
    {
        $labels = [
            'events' => 'development.projidx_fam_events',
            'enterprise' => 'development.projidx_fam_enterprise',
            'government' => 'development.projidx_fam_government',
            'opensource' => 'development.projidx_fam_opensource',
            'other' => 'development.projidx_fam_other',
        ];
        $chips = ['laravel' => 'Laravel', 'wordpress' => 'WordPress', 'prestashop' => 'PrestaShop'];

        $buckets = array_fill_keys(array_keys($labels), []);
        foreach ($all as $project) {
            if (in_array($project->slug, $exclude, true)) {
                continue;
            }
            $tags = preg_split('/\s+/', (string) $project->tags, -1, PREG_SPLIT_NO_EMPTY) ?: [];

            $family = 'other';
            foreach (['events', 'government', 'enterprise', 'opensource'] as $candidate) {
                if (in_array($candidate, $tags, true)) {
                    $family = $candidate;
                    break;
                }
            }

            $chip = null;
            foreach ($chips as $tag => $label) {
                if (in_array($tag, $tags, true)) {
                    $chip = $label;
                    break;
                }
            }

            $buckets[$family][] = [
                'slug' => $project->slug,
                'name' => $project->name,
                'client' => $project->client ?? '',
                'tags' => $project->tags ?? '',
                'chip' => $chip,
                'online' => $project->url !== null && $project->url !== '',
            ];
        }

        // Number the rows in display order (family by family), continuing
        // after the featured cards.
        $no = $startAt;
        $families = [];
        foreach ($labels as $family => $labelKey) {
            if ($buckets[$family] === []) {
                continue;
            }
            $rows = [];
            foreach ($buckets[$family] as $row) {
                $row['no'] = str_pad((string) ++$no, 2, '0', STR_PAD_LEFT);
                $rows[] = $row;
            }
            $families[] = [
                'labelKey' => $labelKey,
                'count' => str_pad((string) count($rows), 2, '0', STR_PAD_LEFT),
                'rows' => $rows,
            ];
        }

        return $families;
    }

    public function clients(ServerRequestInterface $request): ResponseInterface
    {
        // Clients are neutral now: 301 to the canonical /clients listing.
        return $this->redirect($this->urls->route('clients', [], $this->locale($request)), 301);
    }

    public function clientDetail(ServerRequestInterface $request, string $slug = ''): ResponseInterface
    {
        // Clients are neutral now: 301 to the canonical /clients/{slug} fiche.
        return $this->redirect($this->urls->route('clients.detail', ['slug' => $slug], $this->locale($request)), 301);
    }

    /**
     * Retired case-study slugs => current slug, so a renamed study 301s instead of 404ing an indexed
     * address (like ServiceAreas::LEGACY_CITY_SLUGS). Case-study slugs are locale-independent, so one
     * map covers every locale.
     *
     * @var array<string, string>
     */
    private const array LEGACY_PROJECT_SLUGS = [
        'caralliance-be' => 'site-caralliance',
        'gebel-be' => 'site-gebel',
    ];

    public function projectDetail(ServerRequestInterface $request, string $slug = ''): ResponseInterface
    {
        $locale = $this->locale($request);
        $project = $this->projects->find($slug, $locale);

        if ($project === null && isset(self::LEGACY_PROJECT_SLUGS[$slug])) {
            $target = $this->urls->route('development/case-studies', [], $locale)
                . '/' . self::LEGACY_PROJECT_SLUGS[$slug];

            return $this->redirect($target, 301);
        }

        if ($project === null) {
            return $this->html($this->view->render('errors.404', ['status' => 404, 'statusPhrase' => 'Not Found']), 404);
        }

        $all = $this->projects->all($locale);
        $prev = null;
        $next = null;
        $caseIndex = 1;
        foreach ($all as $i => $p) {
            if ($p->slug === $slug) {
                $prev = $all[$i - 1] ?? null;
                $next = $all[$i + 1] ?? null;
                $caseIndex = $i + 1;
                break;
            }
        }

        $sectioned = \App\Support\CaseStudy::sectioned($project->body);

        // CreativeWork: an SVG cover is published as its raster siblings, the form image results use.
        // `about` is the client organisation, always an explicit key so structuredData does not
        // fall back to #lenny; a null (no named client) is stripped.
        $base = $this->baseUrl($request);
        $schemaImage = null;
        if ($project->image !== null && $project->image !== '') {
            $rasterBase = (string) preg_replace('/\.svg$/', '', $project->image);
            $schemaImage = $rasterBase !== $project->image
                ? [$base . $rasterBase . '.jpg', $base . $rasterBase . '.webp', $base . $rasterBase . '.avif']
                : $base . $project->image;
        }
        $caseNode = [
            '@type' => 'CreativeWork',
            'name' => $project->name,
            'creator' => ['@id' => $base . '/#lenny'],
        ];
        if ($project->excerpt !== null && $project->excerpt !== '') {
            $caseNode['description'] = $project->excerpt;
        }
        if ($schemaImage !== null) {
            $caseNode['image'] = $schemaImage;
        }
        if ($project->year !== null) {
            $caseNode['dateCreated'] = (string) $project->year;
        }
        if ($project->updatedAt !== null) {
            try {
                $caseNode['dateModified'] = new \DateTimeImmutable($project->updatedAt, new \DateTimeZone('Europe/Brussels'))->format('c');
            } catch (\Exception) {
            }
        }
        $caseNode['about'] = ($project->client !== null && $project->client !== '')
            ? array_filter([
                '@type' => 'Organization',
                'name' => $project->client,
                'url' => $project->clientSlug !== null
                    ? $base . $this->urls->route('clients.detail', ['slug' => $project->clientSlug], $locale)
                    : null,
            ], static fn (mixed $v): bool => $v !== null)
            : null;

        return $this->html($this->view->render('theme.development.project-detail', $this->pageData($request, 'development/case-studies.detail', [
            'section' => 'development',
            'pageTitle' => $project->name, 'titleContext' => 'navigation.case_studies',
            // The excerpt is the on-page TL;DR (often 160-220 chars); clamp only the
            // <meta> copy to the SERP width, leaving the on-page excerpt full-length.
            'metaDescription' => $this->metaClamp($project->excerpt),
            'ogType' => 'article',
            'ogImage' => '/assets/og/development.png',
            'styles' => ['/assets/case-study.min.css'],
            'scripts' => ['/assets/spotlight.min.js', '/assets/case-study.min.js'],
            'project' => $project,
            'caseIndex' => str_pad((string) $caseIndex, 2, '0', STR_PAD_LEFT),
            'caseBody' => $sectioned['body'],
            'caseToc' => $sectioned['toc'],
            'caseMetrics' => \App\Support\CaseStudy::metrics($project->facts),
            'related' => $this->articles->byProject($slug, $locale),
            'prevProject' => $prev,
            'nextProject' => $next,
            'projectsUrl' => $this->urls->route('development/case-studies', [], $locale),
            'clientUrl' => $project->clientSlug !== null
                ? $this->urls->route('clients.detail', ['slug' => $project->clientSlug], $locale)
                : null,
            'sectionBar' => ['world' => 'navigation.development', 'tagline' => 'sectionbar.dev_projects', 'links' => $this->worldSectionLinks('development', $this->locale($request))],
        ], params: ['slug' => $slug], breadcrumbKey: 'navigation.case_studies', pageNode: $caseNode)));
    }

    public function openSource(ServerRequestInterface $request): ResponseInterface
    {
        $base = $this->baseUrl($request);
        // SoftwareSourceCode for Pulsar, authored by Lenny Obez, to disambiguate the
        // framework from Apache Pulsar in search and structured data.
        $pulsar = json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'SoftwareSourceCode',
            'name' => 'Pulsar Framework',
            'alternateName' => 'Pulsar Framework by Lenny Obez',
            'description' => 'Pulsar, an HMVC PHP 8.5 framework for regulated, security-first systems, created by Lenny Obez. Not affiliated with Apache Pulsar.',
            'codeRepository' => 'https://github.com/LennyObez/pulsar-framework',
            'url' => 'https://github.com/LennyObez/pulsar-framework',
            'programmingLanguage' => ['PHP', 'Rust'],
            'runtimePlatform' => 'PHP 8.5',
            'license' => 'https://www.apache.org/licenses/LICENSE-2.0',
            'author' => ['@id' => $base . '/#lenny'],
            'maintainer' => ['@id' => $base . '/#lenny'],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_THROW_ON_ERROR);

        return $this->html($this->view->render('theme.development.open-source', $this->pageData($request, 'development/open-source', [
            'section' => 'development',
            'softwareJsonLd' => '<script type="application/ld+json">' . $pulsar . '</script>',
            'metaTitle' => $this->translator->translate('seo.title_open_source'),
            'metaDescription' => $this->translator->translate('seo.dev_open_source'),
            'ogType' => 'website',
            'ogImage' => '/assets/og/development.png',
            'scripts' => ['/assets/spotlight.min.js'],
            'sectionBar' => ['world' => 'navigation.development', 'tagline' => 'sectionbar.dev_open_source', 'links' => $this->worldSectionLinks('development', $this->locale($request))],
            // Cul-de-sac page: give it a real exit. National pillar + the dev-tools
            // article are the only genuinely on-topic internal links here (no city
            // satellites, which would be filler on an open-source page).
            'furtherReading' => $this->furtherReading($this->locale($request), [], ['outils-developpeur-web-2026' => 'development.read_tools']),
            'ownProjects' => $this->oss->ownProjects($this->locale($request)),
            'contributions' => $this->oss->contributions($this->locale($request)),
        ], indexKeys: ['ownProjects', 'contributions'], breadcrumbKey: 'navigation.open_source', pageNode: [
            '@type' => 'CollectionPage',
            'name' => $this->translator->translate('seo.h1_open_source'),
            'about' => ['@id' => $this->baseUrl($request) . '/#lenny'],
        ])));
    }

    public function articles(ServerRequestInterface $request): ResponseInterface
    {
        $locale = $this->locale($request);

        return $this->html($this->view->render('theme.articles.index', $this->pageData($request, 'development/articles', [
            'section' => 'development',
            'pageTitle' => 'development.articles_heading', 'titleContext' => 'navigation.development',
            'metaDescription' => $this->translator->translate('seo.dev_articles'),
            'ogType' => 'website',
            'ogImage' => '/assets/og/development.png',
            'scripts' => ['/assets/spotlight.min.js', '/assets/blog.min.js'],
            'overviewUrl' =>$this->urls->route('development', [], $locale),
            'overviewKey' => 'navigation.development',
            'kickerKey' => 'development.articles_kicker',
            'headingKey' => 'development.articles_heading',
            'introKey' => 'development.articles_intro',
            'articles' => $this->articles->byWorld('development', $locale),
            'detailBase' => $this->urls->route('development/articles', [], $locale),
            'sectionBar' => ['world' => 'navigation.development', 'tagline' => 'sectionbar.dev_articles', 'links' => $this->worldSectionLinks('development', $this->locale($request))],
        ], indexKeys: ['articles'], breadcrumbKey: 'navigation.articles', pageNode: ['@type' => 'Blog', 'name' => 'Development build notes'])));
    }

    public function articleDetail(ServerRequestInterface $request, string $slug = ''): ResponseInterface
    {
        return $this->articleDetailResponse($request, $slug, 'development', $this->articles);
    }
}
