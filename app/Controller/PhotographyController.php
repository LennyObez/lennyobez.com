<?php

declare(strict_types=1);

namespace App\Controller;

use App\Repository\ArticleRepositoryInterface;
use App\Repository\GalleryRepositoryInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Pulsar\Config\I18nConfig;
use Pulsar\I18n\Locale\LocalizedUrlGenerator;
use Pulsar\I18n\TranslatorInterface;
use Pulsar\View\Engine\TemplateEngineInterface;

/**
 * Photography world pages: galleries and articles come from the repositories; editorial copy is
 * translated in the templates.
 */
final readonly class PhotographyController extends PageController
{
    public function __construct(
        TemplateEngineInterface $view,
        LocalizedUrlGenerator $urls,
        TranslatorInterface $translator,
        I18nConfig $i18n,
        private GalleryRepositoryInterface $galleries,
        private ArticleRepositoryInterface $articles,
    ) {
        parent::__construct($view, $urls, $translator, $i18n);
    }

    public function portfolio(ServerRequestInterface $request): ResponseInterface
    {
        // Photo work lives on the galleries page; the clients-list portfolio is retired.
        return $this->redirect($this->urls->route('photography/galleries', [], $this->locale($request)), 301);
    }

    public function clients(ServerRequestInterface $request): ResponseInterface
    {
        // Clients are world-agnostic: 301 to the canonical /clients listing.
        return $this->redirect($this->urls->route('clients', [], $this->locale($request)), 301);
    }

    public function index(ServerRequestInterface $request): ResponseInterface
    {
        $html = $this->view->render('theme.photography.index', $this->pageData($request, 'photography', [
            'section' => 'photography',
            'metaTitle' => $this->translator->translate('seo.title_photography'),
            'metaDescription' => $this->translator->translate('seo.photography'),
            'ogType' => 'website',
            'ogImage' => '/assets/og/photography.png',
            'scripts' => ['/assets/spotlight.min.js', '/assets/parallax.min.js', '/assets/entry-hub-path.min.js'],
            'styles' => ['/assets/entry-hub-path.min.css'],
            'heroPreload' => [
                'imagesrcset' => '/assets/images/photography/overview-500.avif 500w, /assets/images/photography/overview-1000.avif 1000w',
                'imagesizes' => '(max-width: 920px) 100vw, 40vw',
            ],
            'sectionBar' => [
                'world' => 'navigation.photography',
                'tagline' => 'sectionbar.photo_index',
                'links' => [
                    ['label' => 'photography.secnav_genres', 'href' => '#genres'],
                    ['label' => 'photography.secnav_process', 'href' => '#process'],
                    ['label' => 'photography.secnav_galleries', 'href' => '#galleries'],
                    ['label' => 'photography.secnav_book', 'href' => '#book'],
                ],
            ],
        ], breadcrumbKey: 'navigation.photography', pageNode: [
            '@type' => 'CollectionPage',
            'name' => $this->translator->translate('seo.h1_photography'),
            'description' => 'Professional photography in Belgium: portrait, corporate, events, automobile, product and reportage. Sony α7 III, full pipeline from briefing to retouching and delivery.',
            'primaryImageOfPage' => $this->baseUrl($request) . '/assets/og/photography.png',
            'significantLink' => [
                $this->baseUrl($request) . $this->urls->route('photography/galleries', [], $this->locale($request)),
                $this->baseUrl($request) . $this->urls->route('photography/services', [], $this->locale($request)),
                $this->baseUrl($request) . $this->urls->route('photography/quote', [], $this->locale($request)),
            ],
        ], extraNodes: $this->imageLicenseNodesFor($request, 'photography')));

        return $this->html($html);
    }

    /**
     * One public delivery page: frames with EXIF readouts, the licence that travels with the files and
     * a licensable ImageObject per frame. Page and embedded metadata render from the same manifest, so
     * they can never disagree.
     */
    public function delivery(ServerRequestInterface $request, string $slug = ''): ResponseInterface
    {
        $delivery = \App\Support\Deliveries::find($slug);
        if ($delivery === null) {
            return $this->html($this->view->render('errors.404', ['status' => 404, 'statusPhrase' => 'Not Found']), 404);
        }

        $locale = $this->locale($request);
        $frames = \App\Support\Deliveries::frames($delivery);
        $ref = $delivery['ref'];
        $dir = $delivery['dir'];
        $client = $delivery['client'];
        $year = $delivery['year'];
        $lead = $delivery['lead'];
        $metaDescriptions = $delivery['metaDescription'] ?? [];
        // The registry is curated code: a malformed entry fails loudly, never renders half a page.
        if (!is_string($ref) || !is_string($dir) || !is_string($client) || !is_int($year) || !is_array($lead) || !is_array($metaDescriptions)) {
            throw new \UnexpectedValueException('Delivery ' . $slug . ' has a malformed registry entry.');
        }
        $deliveryLead = $lead[$locale] ?? $lead['en'] ?? null;
        if ($deliveryLead !== null && !is_string($deliveryLead)) {
            throw new \UnexpectedValueException('Delivery ' . $slug . ' has a non-string lead.');
        }
        $clientSlug = $delivery['clientSlug'] ?? null;
        $refSlug = strtolower($ref);
        $shortRef = (string) preg_replace('/^DL-\d{4}-/', 'DL-', $ref); // Drops the year segment.

        $views = [];
        $nodes = [];
        $ratios = [];
        $firstFile = null;
        foreach ($frames as $i => $f) {
            $file = $f['file'];
            $width = $f['width'];
            $height = $f['height'];
            $body = $f['body'];
            $lens = $f['lens'];
            $exposureParts = $f['exposure'] ?? [];
            // The manifest is generated; a malformed frame means a broken build.
            if (!is_string($file) || !is_int($width) || !is_int($height) || !is_array($exposureParts)
                || ($body !== null && !is_string($body)) || ($lens !== null && !is_string($lens))) {
                throw new \UnexpectedValueException('Delivery ' . $slug . ' has a malformed frame in its manifest.');
            }
            $ratios[] = (float) ($width / $height);
            $firstFile ??= $file;
            $caption = \App\Support\Deliveries::caption($f);
            $capturedIso = null;
            $capturedHuman = null;
            $captured = $f['captured'] ?? null;
            if (!empty($captured) && is_string($captured)) {
                try {
                    $dt = \DateTimeImmutable::createFromFormat('Y:m:d H:i:s', $captured, new \DateTimeZone('Europe/Brussels'));
                    if ($dt !== false) {
                        $capturedIso = $dt->format('c');
                        $capturedHuman = $dt->format('Y-m-d · H:i');
                    }
                } catch (\Exception) {
                }
            }
            $exposureList = [];
            foreach ($exposureParts as $part) {
                if (!is_string($part)) {
                    throw new \UnexpectedValueException('Delivery ' . $slug . ' has a non-string exposure value.');
                }
                $exposureList[] = $part;
            }
            $exposure = implode(' · ', $exposureList);
            // Stable per-frame anchor (a delivery is frozen once handed over), so a takedown
            // notice can pair the licence URL with the exact frame URL.
            $num = str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT);
            // For LCP, a complete set of 1024px variants enables a responsive srcset; otherwise
            // the template serves the single 2048px file.
            $rel = ltrim($dir, '/') . '/' . $file . '-1024.';
            $has1024 = is_file(public_path($rel . 'jpg'))
                && is_file(public_path($rel . 'webp'))
                && is_file(public_path($rel . 'avif'));
            $views[] = [
                'no' => $shortRef . ' · ' . $num,
                'num' => $num,
                'anchor' => 'frame-' . $num,
                'src' => $dir . '/' . $file,
                'width' => $width,
                'height' => $height,
                'has1024' => $has1024,
                'width1024' => (int) round($width * 1024 / max($width, $height)),
                'caption' => $caption,
                'captured' => $capturedHuman,
                'body' => $body,
                'lens' => $lens,
                'exposure' => $exposure,
            ];
            $nodes[] = $this->imageLicenseNode(
                $request,
                $dir . '/' . $file . '.jpg',
                $caption,
                $caption,
                $width,
                $height,
                dateCreated: $capturedIso,
                copyrightYear: $year,
                camera: $body,
                lens: $lens,
                exposure: $exposure !== '' ? $exposure : null,
                licensable: true,
            );
        }
        // An empty manifest fails explicitly: max() of nothing is an error.
        if ($ratios === []) {
            throw new \UnexpectedValueException('Delivery ' . $slug . ' has no frames.');
        }

        return $this->html($this->view->render('theme.photography.delivery', $this->pageData($request, 'photography/deliveries.detail', [
            'section' => 'photography',
            'pageTitle' => $client . ' · ' . $ref,
            'titleContext' => 'navigation.deliveries',
            'metaDescription' => $metaDescriptions[$locale]
                ?? $metaDescriptions['en']
                ?? $this->metaClamp($deliveryLead),
            'ogType' => 'website',
            'ogImage' => $dir . '/' . ($firstFile ?? '') . '.jpg',
            'styles' => ['/assets/delivery.min.css'],
            'scripts' => ['/assets/spotlight.min.js', '/assets/delivery.min.js'],
            'delivery' => $delivery,
            'clientUrl' => !empty($clientSlug) && is_string($clientSlug)
                ? $this->urls->route('clients.detail', ['slug' => $clientSlug], $locale)
                : null,
            'deliveryLead' => $deliveryLead,
            'frames' => $views,
            // The media boxes share the widest frame ratio: landscapes fill the box, portraits
            // letterbox at the same height.
            'frameRatio' => round(max($ratios), 4),
            'frameCount' => str_pad((string) count($views), 2, '0', STR_PAD_LEFT),
            'sectionBar' => ['world' => 'navigation.photography', 'tagline' => 'navigation.deliveries', 'links' => [
                ['label' => 'photography.dlv_nav_licence', 'href' => '#licence'],
                ['label' => 'photography.dlv_nav_frames', 'href' => '#frames'],
                ['label' => 'navigation.photo_quote', 'href' => $this->urls->route('photography/quote', [], $locale)],
            ]],
        ], params: ['slug' => $refSlug], breadcrumbKey: $client . ' · ' . $ref, breadcrumbAncestors: [
            // Explicit trail: the derived one would link /photography/deliveries, which has a
            // localized slug but no route, so the crumb would 404.
            ['key' => 'photography', 'label' => 'navigation.photography'],
        ], pageNode: [
            '@type' => 'CollectionPage',
            'name' => $client . ' · ' . $ref,
            // The works date from the delivery, as the capture timestamps prove. No datePublished:
            // a backdated one would be disprovable and weaken the page as evidence.
            'dateCreated' => $delivery['delivered'],
        ], extraNodes: $nodes)));
    }

    public function galleries(ServerRequestInterface $request): ResponseInterface
    {
        return $this->html($this->view->render('theme.photography.galleries', $this->pageData($request, 'photography/galleries', [
            'section' => 'photography',
            'metaTitle' => $this->translator->translate('seo.title_photo_galleries'),
            'metaDescription' => $this->translator->translate('seo.photo_galleries'),
            'ogType' => 'website',
            'ogImage' => '/assets/og/photography.png',
            'scripts' => ['/assets/spotlight.min.js', '/assets/gallery.min.js'],
            'styles' => ['/assets/gallery-empty.min.css'],
            'galleries' => $this->galleries->allWithPhotos($this->locale($request)),
            'sectionBar' => ['world' => 'navigation.photography', 'tagline' => 'sectionbar.photo_galleries', 'links' => $this->worldSectionLinks('photography', $this->locale($request))],
        ], indexKeys: ['galleries'], breadcrumbKey: 'navigation.gallery', pageNode: ['@type' => 'ImageGallery', 'name' => $this->translator->translate('seo.h1_photo_galleries')])));
    }

    public function behindTheScenes(ServerRequestInterface $request): ResponseInterface
    {
        return $this->html($this->view->render('theme.photography.behind-the-scenes', $this->pageData($request, 'photography/behind-the-scenes', [
            'section' => 'photography',
            'metaTitle' => $this->translator->translate('seo.title_behind_the_scenes'),
            'metaDescription' => $this->translator->translate('seo.photo_bts'),
            'ogType' => 'website',
            'ogImage' => '/assets/og/photography.png',
            'scripts' => ['/assets/spotlight.min.js', '/assets/parallax.min.js'],
            'sectionBar' => ['world' => 'navigation.photography', 'tagline' => 'sectionbar.photo_bts', 'links' => $this->worldSectionLinks('photography', $this->locale($request))],
        ], breadcrumbKey: 'navigation.behind_the_scenes', pageNode: ['@type' => 'WebPage', 'name' => $this->translator->translate('seo.h1_behind_the_scenes')])));
    }

    public function services(ServerRequestInterface $request): ResponseInterface
    {
        $locale = $this->locale($request);

        // City pages of this world. The city slug differs per locale, so the URL is the localized
        // prefix plus that slug, which no @route can build.
        $servicesPrefix = $this->urls->route('photography/services', [], $locale);
        $serviceAreaLinks = [];
        foreach (\App\Support\ServiceAreas::ids() as $id) {
            $area = \App\Support\ServiceAreas::find($id);
            if ($area === null || $area['world'] !== 'photography') {
                continue;
            }
            $content = \App\Support\ServiceAreas::content($id, $locale);
            $serviceAreaLinks[] = [
                'href' => $servicesPrefix . '/' . \App\Support\ServiceAreas::slug($id, $locale),
                'name' => $content['h1'],
                'city' => $content['city'],
            ];
        }

        return $this->html($this->view->render('theme.photography.services', $this->pageData($request, 'photography/services', [
            'section' => 'photography',
            'metaTitle' => $this->translator->translate('seo.title_photo_services'),
            'metaDescription' => $this->translator->translate('seo.photo_services'),
            'ogType' => 'website',
            'ogImage' => '/assets/og/photography.png',
            'scripts' => ['/assets/spotlight.min.js'],
            'serviceAreaLinks' => $serviceAreaLinks,
            'serviceAreasUrl' => $this->urls->route('service-areas', [], $locale),
            'sectionBar' => ['world' => 'navigation.photography', 'tagline' => 'sectionbar.photo_services', 'links' => $this->worldSectionLinks('photography', $locale)],
            'faq' => \App\Support\Faq::items($this->translator, 'photo'),
            'faqHeading' => $this->translator->translate('faq.heading'),
            'faqJsonLd' => \App\Support\Faq::jsonLd($this->translator, 'photo'),
        ], breadcrumbKey: 'navigation.services', pageNode: [
            '@type' => 'Service',
            'name' => $this->translator->translate('seo.h1_photo_services'),
            'serviceType' => 'Photography',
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
            ],
        ])));
    }

    /**
     * City page /photography/services/{city-slug}. The slug differs per locale, so it is resolved against
     * any locale's slug in this world, and canonical + hreflang are built from the per-locale slugs.
     */
    public function serviceArea(ServerRequestInterface $request, string $slug = ''): ResponseInterface
    {
        $id = \App\Support\ServiceAreas::resolveId($slug, 'photography');

        if ($id === null) {
            return $this->html($this->view->render('errors.404', ['status' => 404, 'statusPhrase' => 'Not Found']), 404);
        }

        $locale = $this->locale($request);
        $base = $this->baseUrl($request);
        $area = \App\Support\ServiceAreas::content($id, $locale);

        $localeUrls = [];
        foreach ($this->i18n->supportedLocales as $loc) {
            $localeUrls[$loc] = $this->urls->route('photography/services', [], $loc)
                . '/' . \App\Support\ServiceAreas::slug($id, $loc);
        }
        $seo = $this->seoExplicit($request, $localeUrls[$locale], $localeUrls);

        // Internal links to the other photography cities.
        $servicesPrefix = $this->urls->route('photography/services', [], $locale);
        $neighbors = array_map(
            // Localized exonyms, not the canonical city names.
            fn (array $s): array => ['city' => \App\Support\ServiceAreas::cityName($s['id'], $locale), 'href' => $servicesPrefix . '/' . $s['slug']],
            \App\Support\ServiceAreas::siblings($id, $locale),
        );

        // Same view model as the development city pages; reviews come from the shared
        // `testimonials` catalog.
        $cityLabels = \App\Support\ServiceAreas::cityLabels($locale, 'photography');
        $cityMeta = \App\Support\ServiceAreas::cityMeta($id, $locale);
        if ($cityMeta !== null) {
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
            usort($cityMeta['clients'], static fn (array $a, array $b): int => strcasecmp($a['name'], $b['name']));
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
            'serviceType' => 'Photography',
            'name' => $area['h1'],
            'areaServed' => ['@type' => 'City', 'name' => $area['city']],
            'provider' => ['@id' => $base . '/#org'],
        ];

        $data = $this->pageData($request, 'photography/services.area', [
            'section' => 'photography',
            'pageTitle' => $area['h1'], 'titleContext' => 'navigation.services',
            'metaDescription' => $area['meta'],
            'ogType' => 'website',
            // Per-city OG card when the build generated one, else the world card.
            'ogImage' => is_file(public_path('assets/og/sa_' . $id . '.' . $locale . '.png'))
                ? '/assets/og/sa_' . $id . '.' . $locale . '.png'
                : '/assets/og/photography.png',
            'scripts' => ['/assets/spotlight.min.js'],
            'styles' => ['/assets/local-seo.min.css'],
            'area' => $area,
            'neighbors' => $neighbors,
            'cityMeta' => $cityMeta,
            'cityLabels' => $cityLabels,
            'cityName' => \App\Support\ServiceAreas::cityName($id, $locale),
            'serviceAreasUrl' => $this->urls->route('service-areas', [], $locale),
            'servicesUrl' => $this->urls->route('photography/services', [], $locale),
            'sectionBar' => ['world' => 'navigation.photography', 'tagline' => 'sectionbar.photo_services', 'links' => $this->worldSectionLinks('photography', $locale)],
        ], params: ['slug' => $slug], breadcrumbKey: 'navigation.services', pageNode: $pageNode);

        // Replace the params-based SEO and JSON-LD with the manual per-locale bundle so every
        // URL carries each language's own slug.
        $data = [...$data, ...$seo];
        $data['jsonLd'] = $this->structuredData($request, 'photography/services.area', $seo['canonicalUrl'], 'navigation.services', $pageNode);

        return $this->html($this->view->render('theme.photography.service-area', $data));
    }

    public function articles(ServerRequestInterface $request): ResponseInterface
    {
        $locale = $this->locale($request);

        return $this->html($this->view->render('theme.articles.index', $this->pageData($request, 'photography/articles', [
            'section' => 'photography',
            'pageTitle' => 'photography.articles_heading', 'titleContext' => 'navigation.photography',
            'metaDescription' => $this->translator->translate('seo.photo_articles'),
            'ogType' => 'website',
            'ogImage' => '/assets/og/photography.png',
            'scripts' => ['/assets/spotlight.min.js', '/assets/blog.min.js'],
            'overviewUrl' =>$this->urls->route('photography', [], $locale),
            'overviewKey' => 'navigation.photography',
            'kickerKey' => 'photography.articles_kicker',
            'headingKey' => 'photography.articles_heading',
            'introKey' => 'photography.articles_intro',
            'articles' => $this->articles->byWorld('photography', $locale),
            'detailBase' => $this->urls->route('photography/articles', [], $locale),
            'sectionBar' => ['world' => 'navigation.photography', 'tagline' => 'sectionbar.photo_articles', 'links' => $this->worldSectionLinks('photography', $this->locale($request))],
        ], indexKeys: ['articles'], breadcrumbKey: 'navigation.articles', pageNode: ['@type' => 'Blog', 'name' => 'Photography field and studio notes'])));
    }

    public function articleDetail(ServerRequestInterface $request, string $slug = ''): ResponseInterface
    {
        return $this->articleDetailResponse($request, $slug, 'photography', $this->articles);
    }
}
