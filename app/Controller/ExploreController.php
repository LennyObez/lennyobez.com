<?php

declare(strict_types=1);

namespace App\Controller;

use App\Repository\ArticleRepositoryInterface;
use App\Repository\GearRepositoryInterface;
use App\Repository\LocationRepositoryInterface;
use App\Repository\ProjectRepositoryInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Pulsar\Config\I18nConfig;
use Pulsar\I18n\Locale\LocalizedUrlGenerator;
use Pulsar\I18n\TranslatorInterface;
use Pulsar\View\Engine\TemplateEngineInterface;

/**
 * Explore world pages: locations, gear and articles come from the repositories; editorial copy is
 * translated in the templates.
 */
final readonly class ExploreController extends PageController
{
    public function __construct(
        TemplateEngineInterface $view,
        LocalizedUrlGenerator $urls,
        TranslatorInterface $translator,
        I18nConfig $i18n,
        private LocationRepositoryInterface $locations,
        private GearRepositoryInterface $gear,
        private ArticleRepositoryInterface $articles,
        private ProjectRepositoryInterface $projects,
    ) {
        parent::__construct($view, $urls, $translator, $i18n);
    }

    public function portfolio(ServerRequestInterface $request): ResponseInterface
    {
        $locale = $this->locale($request);

        return $this->html($this->view->render('theme.explore.portfolio', $this->pageData($request, 'explore/portfolio', [
            'section' => 'explore',
            // Noindex while no explore project is published; SitemapController::EXCLUDE lists
            // this route too. Remove both once explore projects are published.
            'metaRobots' => 'noindex, follow',
            'metaTitle' => $this->translator->translate('seo.title_explore_portfolio'),
            'metaDescription' => $this->translator->translate('seo.explore_portfolio'),
            'ogType' => 'website',
            'ogImage' => '/assets/og/explore.png',
            'scripts' => ['/assets/spotlight.min.js'],
            'projects' => $this->projects->byWorld('explore', $locale),
            'sectionBar' => ['world' => 'navigation.explore', 'tagline' => 'sectionbar.explore_index', 'links' => $this->worldSectionLinks('explore', $this->locale($request))],
        ], indexKeys: ['projects'], breadcrumbKey: 'navigation.portfolio', pageNode: ['@type' => 'CollectionPage', 'name' => $this->translator->translate('seo.h1_explore_portfolio')])));
    }

    public function clients(ServerRequestInterface $request): ResponseInterface
    {
        // Clients are world-agnostic: 301 to the canonical /clients listing.
        return $this->redirect($this->urls->route('clients', [], $this->locale($request)), 301);
    }

    public function index(ServerRequestInterface $request): ResponseInterface
    {
        $locale = $this->locale($request);

        // Live counts for the field log and locations teaser; the field-notes strip switches
        // server-side to its zero-posts variant while nothing is published.
        $fieldNotes = $this->articles->byWorld('explore', $locale);
        $locationCount = \count($this->locations->all($locale));

        // Published disciplines only: a held discipline's card keeps linking to the locations
        // map until its page goes live.
        $disciplinesPrefix = $this->urls->route('explore/disciplines', [], $locale);
        $disciplineUrls = [];
        foreach (\App\Support\Disciplines::published() as $did) {
            $disciplineUrls[$did] = $disciplinesPrefix . '/' . \App\Support\Disciplines::slug($did, $locale);
        }

        $html = $this->view->render('theme.explore.index', $this->pageData($request, 'explore', [
            'disciplineUrls' => $disciplineUrls,
            'section' => 'explore',
            'metaTitle' => $this->translator->translate('seo.title_explore'),
            'metaDescription' => $this->translator->translate('seo.explore'),
            'ogType' => 'website',
            'ogImage' => '/assets/og/explore.png',
            'scripts' => ['/assets/spotlight.min.js', '/assets/draw.min.js', '/assets/parallax.min.js', '/assets/entry-hub-path.min.js'],
            'styles' => ['/assets/entry-hub-path.min.css', '/assets/explore-middle.min.css'],
            'fieldNotes' => \array_slice($fieldNotes, 0, 3),
            'fieldNoteCount' => \count($fieldNotes),
            'fieldNotesBase' => $this->urls->route('explore/articles', [], $locale),
            'locationCount' => $locationCount,
            'heroPreload' => [
                'imagesrcset' => '/assets/images/explore/overview-500.avif 500w, /assets/images/explore/overview-1000.avif 1000w',
                'imagesizes' => '(max-width: 920px) 100vw, 40vw',
            ],
            'sectionBar' => [
                'world' => 'navigation.explore',
                'tagline' => 'sectionbar.explore_index',
                'links' => [
                    ['label' => 'explore.secnav_pursuits', 'href' => '#pursuits'],
                    ['label' => 'explore.secnav_climbing', 'href' => '#climbing'],
                    ['label' => 'explore.secnav_locations', 'href' => '#locations'],
                    ['label' => 'explore.secnav_articles', 'href' => '#articles'],
                ],
            ],
            'faq' => \App\Support\Faq::items($this->translator, 'explore'),
            'faqHeading' => $this->translator->translate('faq.heading'),
            'faqJsonLd' => \App\Support\Faq::jsonLd($this->translator, 'explore'),
        ], breadcrumbKey: 'navigation.explore', pageNode: [
            '@type' => 'CollectionPage',
            'name' => $this->translator->translate('seo.h1_explore'),
            'description' => $this->translator->translate('seo.explore'),
            'primaryImageOfPage' => $this->baseUrl($request) . '/assets/og/explore.png',
            'significantLink' => [
                $this->baseUrl($request) . $this->urls->route('explore/locations', [], $this->locale($request)),
                $this->baseUrl($request) . $this->urls->route('explore/gear', [], $this->locale($request)),
                $this->baseUrl($request) . $this->urls->route('explore/articles', [], $this->locale($request)),
            ],
        ], extraNodes: $this->imageLicenseNodesFor($request, 'explore')));

        return $this->html($html);
    }

    public function services(ServerRequestInterface $request): ResponseInterface
    {
        $locale = $this->locale($request);
        // Pin the translator to the render locale before building the Service node:
        // its serviceType and areaServed labels are resolved here, ahead of pageData().
        $this->applyRenderLocale($locale);

        return $this->html($this->view->render('theme.explore.services', $this->pageData($request, 'explore/services', [
            'section' => 'explore',
            'metaTitle' => $this->translator->translate('seo.title_explore_services'),
            'metaDescription' => $this->translator->translate('seo.explore_services'),
            'ogType' => 'website',
            'ogImage' => '/assets/og/explore.png',
            'scripts' => ['/assets/spotlight.min.js'],
            'sectionBar' => ['world' => 'navigation.explore', 'tagline' => 'sectionbar.explore_index', 'links' => $this->worldSectionLinks('explore', $locale)],
        ], breadcrumbKey: 'navigation.services', pageNode: [
            '@type' => 'Service',
            'name' => $this->translator->translate('seo.h1_explore_services'),
            'serviceType' => $this->translator->translate('explore.services_schema_type'),
            'provider' => ['@id' => $this->baseUrl($request) . '/#org'],
            'areaServed' => [
                ['@type' => 'AdministrativeArea', 'name' => $this->translator->translate('explore.area_wallonia')],
                ['@type' => 'AdministrativeArea', 'name' => $this->translator->translate('explore.area_ardenne')],
                ['@type' => 'Country', 'name' => $this->translator->translate('explore.area_belgium')],
                ['@type' => 'Country', 'name' => $this->translator->translate('explore.area_luxembourg')],
                ['@type' => 'Country', 'name' => $this->translator->translate('explore.area_france')],
            ],
        ])));
    }

    public function articles(ServerRequestInterface $request): ResponseInterface
    {
        $locale = $this->locale($request);

        return $this->html($this->view->render('theme.articles.index', $this->pageData($request, 'explore/articles', [
            'section' => 'explore',
            // Noindex while no explore article is published; SitemapController::EXCLUDE lists
            // this route too. Remove both once explore articles are published.
            'metaRobots' => 'noindex, follow',
            'pageTitle' => 'navigation.articles', 'titleContext' => 'navigation.explore',
            'metaDescription' => $this->translator->translate('seo.explore_articles'),
            'ogType' => 'website',
            'ogImage' => '/assets/og/explore.png',
            'scripts' => ['/assets/spotlight.min.js', '/assets/blog.min.js'],
            'overviewUrl' =>$this->urls->route('explore', [], $locale),
            'overviewKey' => 'navigation.explore',
            'kickerKey' => 'explore.articles_kicker',
            'headingKey' => 'explore.articles_heading',
            'introKey' => 'explore.articles_intro',
            'articles' => $this->articles->byWorld('explore', $locale),
            'detailBase' => $this->urls->route('explore/articles', [], $locale),
            'sectionBar' => ['world' => 'navigation.explore', 'tagline' => 'sectionbar.explore_articles', 'links' => $this->worldSectionLinks('explore', $this->locale($request))],
        ], indexKeys: ['articles'], breadcrumbKey: 'navigation.articles', pageNode: ['@type' => 'Blog', 'name' => 'Explore field notes'])));
    }

    public function articleDetail(ServerRequestInterface $request, string $slug = ''): ResponseInterface
    {
        return $this->articleDetailResponse($request, $slug, 'explore', $this->articles);
    }

    public function locations(ServerRequestInterface $request): ResponseInterface
    {
        $locale = $this->locale($request);
        $locations = $this->locations->all($locale);

        // The table stores the untranslated place name, so region exonyms are localized here;
        // the activity type is localized in the template (explore.locations_filter_* keys).
        $regionLabels = [];
        foreach ($locations as $location) {
            $region = $location->region ?? '';
            if ($region !== '') {
                $regionLabels[$region] = $this->localizedRegion($region, $locale);
            }
        }

        return $this->html($this->view->render('theme.explore.locations', $this->pageData($request, 'explore/locations', [
            'section' => 'explore',
            'metaTitle' => $this->translator->translate('seo.title_explore_locations'),
            'metaDescription' => $this->translator->translate('seo.explore_locations'),
            'ogType' => 'website',
            'ogImage' => '/assets/og/explore.png',
            'scripts' => ['/assets/spotlight.min.js', '/assets/locmap.min.js'],
            'locations' => $locations,
            'regionLabels' => $regionLabels,
            'sectionBar' => ['world' => 'navigation.explore', 'tagline' => 'sectionbar.explore_locations', 'links' => $this->worldSectionLinks('explore', $locale)],
        ], indexKeys: ['locations'], breadcrumbKey: 'navigation.locations', pageNode: ['@type' => 'WebPage', 'name' => $this->translator->translate('seo.h1_explore_locations')])));
    }

    /**
     * Localize a stored place name: only exonyms that differ per locale are mapped, every other
     * name reads the same in all four languages and passes through.
     */
    private function localizedRegion(string $region, string $locale): string
    {
        return match ($region) {
            'Liège' => match ($locale) {
                'nl' => 'Luik',
                'de' => 'Lüttich',
                default => 'Liège',
            },
            default => $region,
        };
    }

    public function gear(ServerRequestInterface $request): ResponseInterface
    {
        $locale = $this->locale($request);

        return $this->html($this->view->render('theme.explore.gear', $this->pageData($request, 'explore/gear', [
            'section' => 'explore',
            'metaTitle' => $this->translator->translate('seo.title_explore_gear'),
            'metaDescription' => $this->translator->translate('seo.explore_gear'),
            'ogType' => 'website',
            'ogImage' => '/assets/og/explore.png',
            'scripts' => ['/assets/spotlight.min.js'],
            'cameraGear' => $this->gear->byCategory('camera', $locale),
            'vehicleGear' => $this->gear->byCategory('vehicle', $locale),
            'safetyGear' => $this->gear->byCategory('safety', $locale),
            'techGear' => $this->gear->byCategory('tech', $locale),
            'sectionBar' => ['world' => 'navigation.explore', 'tagline' => 'sectionbar.explore_gear', 'links' => $this->worldSectionLinks('explore', $this->locale($request))],
        ], indexKeys: ['cameraGear', 'vehicleGear', 'safetyGear', 'techGear'], breadcrumbKey: 'navigation.gear', pageNode: ['@type' => 'WebPage', 'name' => $this->translator->translate('seo.h1_explore_gear')])));
    }
}
