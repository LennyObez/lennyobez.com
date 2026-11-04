<?php

declare(strict_types=1);

namespace App\Controller;

use App\Repository\ArticleRepositoryInterface;
use App\Support\CompetitorCatalog;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Pulsar\Config\I18nConfig;
use Pulsar\I18n\Locale\LocalizedUrlGenerator;
use Pulsar\I18n\TranslatorInterface;
use Pulsar\View\Engine\TemplateEngineInterface;

/**
 * Pages that belong to no single world (about, legal, sitemap, blog...). The cross-world blog and single
 * posts come from the article repository; editorial copy is translated in the templates.
 */
final readonly class SitePagesController extends PageController
{
    public function __construct(
        TemplateEngineInterface $view,
        LocalizedUrlGenerator $urls,
        TranslatorInterface $translator,
        I18nConfig $i18n,
        private ArticleRepositoryInterface $articles,
        private CompetitorCatalog $competitors,
    ) {
        parent::__construct($view, $urls, $translator, $i18n);
    }

    public function about(ServerRequestInterface $request): ResponseInterface
    {
        return $this->html($this->view->render('theme.about.index', $this->pageData($request, 'about', [
            'section' => 'neutral',
            'metaTitle' => $this->translator->translate('seo.title_about'),
            'metaDescription' => $this->translator->translate('seo.about'),
            'ogType' => 'profile',
            'scripts' => ['/assets/spotlight.min.js'],
            'styles' => ['/assets/resume.min.css'],
            'sectionBar' => ['world' => 'navigation.about', 'tagline' => 'sectionbar.about', 'links' => $this->generalSectionLinks($this->locale($request))],
            'testimonials' => \App\Support\Testimonials::items($this->translator, 6),
            'testimonialsHeading' => $this->translator->translate('testimonials.heading'),
            'testimonialsKicker' => $this->translator->translate('testimonials.kicker'),
            'testimonialsMore' => $this->urls->route('testimonials', [], $this->locale($request)),
        ], breadcrumbKey: 'navigation.about', pageNode: [
            '@type' => ['WebPage', 'ProfilePage'],
            'name' => $this->translator->translate('seo.h1_about'),
            'mainEntity' => ['@id' => $this->baseUrl($request) . '/#lenny'],
        ], extraNodes: $this->imageLicenseNodesFor($request, 'about'))));
    }

    public function testimonials(ServerRequestInterface $request): ResponseInterface
    {
        return $this->html($this->view->render('theme.testimonials', $this->pageData($request, 'testimonials', [
            'section' => 'neutral',
            'metaTitle' => $this->translator->translate('seo.title_testimonials'),
            'metaDescription' => $this->translator->translate('seo.testimonials'),
            'ogType' => 'website',
            'testimonials' => \App\Support\Testimonials::items($this->translator),
            'testimonialsHeading' => $this->translator->translate('testimonials.heading'),
            'testimonialsKicker' => $this->translator->translate('testimonials.kicker'),
            'sectionBar' => ['world' => 'navigation.testimonials', 'tagline' => 'testimonials.kicker', 'links' => $this->generalSectionLinks($this->locale($request))],
        ], breadcrumbKey: 'navigation.testimonials', pageNode: [
            '@type' => 'CollectionPage',
            'name' => $this->translator->translate('seo.h1_testimonials'),
            'about' => ['@id' => $this->baseUrl($request) . '/#org'],
        ])));
    }

    public function serviceAreas(ServerRequestInterface $request): ResponseInterface
    {
        $base = $this->baseUrl($request);
        $locale = $this->locale($request);

        // City pages of every world: localized {world}/services prefix plus the per-locale city slug.
        $localPages = [];
        foreach (\App\Support\ServiceAreas::ids() as $id) {
            $area = \App\Support\ServiceAreas::find($id);
            if ($area === null) {
                continue;
            }
            $content = \App\Support\ServiceAreas::content($id, $locale);
            $localPages[] = [
                'href' => $this->urls->route($area['world'] . '/services', [], $locale)
                    . '/' . \App\Support\ServiceAreas::slug($id, $locale),
                'name' => $content['h1'],
                'city' => $content['city'],
            ];
        }

        return $this->html($this->view->render('theme.service-areas', $this->pageData($request, 'service-areas', [
            'section' => 'neutral',
            'metaTitle' => $this->translator->translate('seo.title_service_areas'),
            'metaDescription' => $this->translator->translate('seo.service_areas'),
            'ogType' => 'website',
            'localPages' => $localPages,
            'sectionBar' => ['world' => 'navigation.service_areas', 'tagline' => 'service_areas.kicker', 'links' => $this->generalSectionLinks($this->locale($request))],
        ], breadcrumbKey: 'navigation.service_areas', pageNode: [
            '@type' => 'Service',
            'name' => $this->translator->translate('seo.h1_service_areas'),
            'serviceType' => 'Web development, photography, location scouting',
            'provider' => ['@id' => $base . '/#org'],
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

    public function colophon(ServerRequestInterface $request): ResponseInterface
    {
        return $this->html($this->view->render('theme.colophon', $this->pageData($request, 'colophon', [
            'section' => 'neutral',
            'metaTitle' => $this->translator->translate('seo.title_colophon'),
            'metaDescription' => $this->translator->translate('seo.colophon'),
            'ogType' => 'website',
            'sectionBar' => ['world' => 'navigation.colophon', 'tagline' => 'sectionbar.colophon', 'links' => $this->generalSectionLinks($this->locale($request))],
        ], breadcrumbKey: 'navigation.colophon', pageNode: ['@type' => 'WebPage', 'name' => $this->translator->translate('seo.h1_colophon')])));
    }

    public function press(ServerRequestInterface $request): ResponseInterface
    {
        $base = $this->baseUrl($request);
        $t = $this->translator;

        // Media mentions as standalone nodes about the site's Person, so search engines associate
        // the coverage with that entity.
        $mentions = [
            [
                '@type' => 'NewsArticle',
                'headline' => $t->translate('press.m_lavenir_title'),
                'url' => 'https://www.lavenir.net/regions/huy-waremme/huy/2020/07/21/en-images-lenny-a-escalade-la-collegiale-de-huy-4AE4R52L45F3VD6MSTF6KI5MHQ/',
                'datePublished' => '2020-07-21',
                'image' => $base . '/assets/images/press/lavenir.jpg',
                'publisher' => ['@type' => 'NewsMediaOrganization', 'name' => "L'Avenir"],
                'about' => ['@id' => $base . '/#lenny'],
            ],
            [
                '@type' => 'NewsArticle',
                'headline' => $t->translate('press.m_sudinfo_title'),
                'url' => 'https://www.sudinfo.be/id224358/article/2020-07-20/une-ascension-un-peu-folle-huy-lenny-le-spiderman-amaytois-gravit-la-collegiale',
                'datePublished' => '2020-07-20',
                'publisher' => ['@type' => 'NewsMediaOrganization', 'name' => 'SudInfo'],
                'about' => ['@id' => $base . '/#lenny'],
            ],
            [
                '@type' => 'NewsArticle',
                'headline' => $t->translate('press.m_batta_title'),
                'url' => 'https://www.sudinfo.be/id257502/article/2020-09-29/lenny-le-spiderman-amaytois-veut-sauter-dune-tour-batta-lautre-et-se-fait',
                'datePublished' => '2020-09-29',
                'publisher' => ['@type' => 'NewsMediaOrganization', 'name' => 'SudInfo'],
                'about' => ['@id' => $base . '/#lenny'],
            ],
            [
                '@type' => 'CreativeWork',
                'name' => $t->translate('press.m_funradio_title'),
                'url' => 'https://www.funradio.fr/evenements/bruno-dans-la-radio-du-09-octobre-2020-7800894599',
                'datePublished' => '2020-10-09',
                'publisher' => ['@type' => 'Organization', 'name' => 'Fun Radio Belgique'],
                'about' => ['@id' => $base . '/#lenny'],
            ],
        ];
        $pressJson = json_encode([
            '@context' => 'https://schema.org',
            '@graph' => $mentions,
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_THROW_ON_ERROR);

        return $this->html($this->view->render('theme.press', $this->pageData($request, 'press', [
            'section' => 'neutral',
            'styles' => ['/assets/press.min.css'],
            'pressJsonLd' => '<script type="application/ld+json">' . $pressJson . '</script>',
            'metaTitle' => $this->translator->translate('press.meta_title'),
            'metaDescription' => $this->translator->translate('press.meta_description'),
            'ogType' => 'website',
            'sectionBar' => ['world' => 'navigation.press', 'tagline' => 'press.tagline', 'links' => $this->generalSectionLinks($this->locale($request))],
        ], breadcrumbKey: 'navigation.press', pageNode: ['@type' => 'WebPage', 'name' => $this->translator->translate('press.h1')])));
    }

    public function legal(ServerRequestInterface $request): ResponseInterface
    {
        return $this->html($this->view->render('theme.legal.index', $this->pageData($request, 'legal', [
            'section' => 'neutral',
            'pageTitle' => 'navigation.legal',
            'metaDescription' => $this->translator->translate('seo.legal'),
            // Indexable: privacy and terms live on their own pages, so this is a real legal notice
            // carrying the publisher identity search engines look for on a commercial site.
            'metaRobots' => 'index, follow',
            'ogType' => 'website',
            'sectionBar' => ['world' => 'navigation.legal', 'tagline' => 'sectionbar.legal', 'links' => $this->generalSectionLinks($this->locale($request))],
        ], breadcrumbKey: 'navigation.legal', pageNode: ['@type' => 'WebPage', 'name' => 'Legal'])));
    }

    public function termsOfSale(ServerRequestInterface $request): ResponseInterface
    {
        return $this->html($this->view->render('theme.legal.longform', $this->pageData($request, 'terms-of-sale', [
            'section' => 'neutral',
            'pageTitle' => 'terms.page_heading',
            'metaDescription' => $this->translator->translate('terms.meta_description'),
            'metaRobots' => 'index, follow',
            'ogType' => 'website',
            'lfHeading' => $this->translator->translate('terms.page_heading'),
            'lfIntro' => $this->translator->translate('terms.page_intro'),
            'lfBody' => $this->translator->translate('terms.body'),
            'lfKicker' => 'navigation.terms_of_sale',
            'lfDownloadUrl' => '/assets/formulaire-retractation-' . $this->locale($request) . '.pdf',
            'lfDownloadLabel' => $this->translator->translate('terms.form_download'),
            'sectionBar' => ['world' => 'navigation.legal', 'tagline' => 'sectionbar.legal', 'links' => $this->generalSectionLinks($this->locale($request))],
        ], breadcrumbKey: 'navigation.terms_of_sale', pageNode: ['@type' => 'WebPage', 'name' => $this->translator->translate('terms.page_heading')])));
    }

    public function accessibility(ServerRequestInterface $request): ResponseInterface
    {
        return $this->html($this->view->render('theme.legal.longform', $this->pageData($request, 'accessibility', [
            'section' => 'neutral',
            'pageTitle' => 'accessibility.page_heading',
            'metaDescription' => $this->translator->translate('accessibility.meta_description'),
            'metaRobots' => 'index, follow',
            'ogType' => 'website',
            'lfHeading' => $this->translator->translate('accessibility.page_heading'),
            'lfIntro' => $this->translator->translate('accessibility.page_intro'),
            'lfBody' => $this->translator->translate('accessibility.body'),
            'lfKicker' => 'navigation.accessibility',
            'sectionBar' => ['world' => 'navigation.legal', 'tagline' => 'sectionbar.legal', 'links' => $this->generalSectionLinks($this->locale($request))],
        ], breadcrumbKey: 'navigation.accessibility', pageNode: ['@type' => 'WebPage', 'name' => $this->translator->translate('accessibility.page_heading')])));
    }

    public function privacy(ServerRequestInterface $request): ResponseInterface
    {
        return $this->html($this->view->render('theme.legal.longform', $this->pageData($request, 'privacy', [
            'section' => 'neutral',
            'pageTitle' => 'privacy.page_heading',
            'metaDescription' => $this->translator->translate('privacy.meta_description'),
            'metaRobots' => 'index, follow',
            'ogType' => 'website',
            'lfHeading' => $this->translator->translate('privacy.page_heading'),
            'lfIntro' => $this->translator->translate('privacy.page_intro'),
            'lfBody' => $this->translator->translate('privacy.body'),
            'lfKicker' => 'navigation.privacy',
            'sectionBar' => ['world' => 'navigation.legal', 'tagline' => 'sectionbar.legal', 'links' => $this->generalSectionLinks($this->locale($request))],
        ], breadcrumbKey: 'navigation.privacy', pageNode: ['@type' => 'WebPage', 'name' => $this->translator->translate('privacy.page_heading')])));
    }

    public function sitemap(ServerRequestInterface $request): ResponseInterface
    {
        $locale = $this->locale($request);

        // City pages grouped by world; the city slug differs per locale, so no @route in the
        // template can build the URL.
        $serviceAreaPages = [];
        foreach (\App\Support\ServiceAreas::ids() as $id) {
            $area = \App\Support\ServiceAreas::find($id);
            if ($area === null) {
                continue;
            }
            $content = \App\Support\ServiceAreas::content($id, $locale);
            $serviceAreaPages[$area['world']][] = [
                'href' => $this->urls->route($area['world'] . '/services', [], $locale)
                    . '/' . \App\Support\ServiceAreas::slug($id, $locale),
                'name' => $content['h1'],
            ];
        }

        // Comparison pages exist only when their private entries are present.
        $comparisonPages = [];
        foreach ($this->competitors->ids() as $id) {
            $comparisonPages[] = [
                'href' => $this->urls->route('development', [], $locale) . '/alternatives/' . $this->competitors->slug($id, $locale),
                'name' => $this->competitors->viewModel($this->translator, $id, $locale)['h1'],
            ];
        }

        return $this->html($this->view->render('theme.sitemap', $this->pageData($request, 'sitemap', [
            'section' => 'neutral',
            'metaTitle' => $this->translator->translate('seo.title_sitemap'),
            'metaDescription' => $this->translator->translate('seo.sitemap'),
            'ogType' => 'website',
            'serviceAreaPages' => $serviceAreaPages,
            'comparisonPages' => $comparisonPages,
            'sectionBar' => ['world' => 'navigation.sitemap', 'tagline' => 'sectionbar.sitemap', 'links' => $this->generalSectionLinks($locale)],
        ], breadcrumbKey: 'navigation.sitemap', pageNode: ['@type' => 'WebPage', 'name' => $this->translator->translate('seo.h1_sitemap')])));
    }

    public function blog(ServerRequestInterface $request): ResponseInterface
    {
        $locale = $this->locale($request);

        // Card links point at each article's canonical home, never an alias that 301s: internal
        // links must not go through a redirect.
        $articleBases = [
            'development' => $this->urls->route('development/articles', [], $locale),
            'photography' => $this->urls->route('photography/articles', [], $locale),
            'explore' => $this->urls->route('explore/articles', [], $locale),
            'general' => $this->urls->route('blog', [], $locale),
        ];

        return $this->html($this->view->render('theme.blog.index', $this->pageData($request, 'blog', [
            'section' => 'neutral',
            'metaTitle' => $this->translator->translate('seo.title_blog'),
            'metaDescription' => $this->translator->translate('seo.blog'),
            'ogType' => 'website',
            'scripts' => ['/assets/spotlight.min.js', '/assets/blog.min.js'],
            'articles' => $this->articles->all($locale),
            'articleBases' => $articleBases,
            'sectionBar' => ['world' => 'navigation.blog', 'tagline' => 'sectionbar.blog', 'links' => $this->generalSectionLinks($locale)],
        ], breadcrumbKey: 'navigation.blog', pageNode: ['@type' => 'Blog', 'name' => $this->translator->translate('seo.h1_blog')])));
    }

    /**
     * Standalone FAQ page: every world's questions rendered visibly, with one combined FAQPage JSON-LD.
     */
    public function faq(ServerRequestInterface $request): ResponseInterface
    {
        $t = $this->translator;

        return $this->html($this->view->render('theme.faq', $this->pageData($request, 'frequently-asked-questions', [
            'section' => 'neutral',
            'metaTitle' => $t->translate('seo.title_faq'),
            'metaDescription' => $t->translate('seo.faq'),
            'ogType' => 'website',
            'faqDev' => \App\Support\Faq::items($t, 'dev'),
            'faqPhoto' => \App\Support\Faq::items($t, 'photo'),
            'faqExplore' => \App\Support\Faq::items($t, 'explore'),
            'faqDevHeading' => $t->translate('navigation.development'),
            'faqPhotoHeading' => $t->translate('navigation.photography'),
            'faqExploreHeading' => $t->translate('navigation.explore'),
            'faqJsonLd' => \App\Support\Faq::allJsonLd($t),
            'sectionBar' => ['world' => 'navigation.faq', 'tagline' => 'faq.heading', 'links' => $this->generalSectionLinks($this->locale($request))],
        ], breadcrumbKey: 'navigation.faq', pageNode: ['@type' => 'WebPage', 'name' => $this->translator->translate('seo.h1_faq')])));
    }

    /** Short /faq alias: 301 to the long localized canonical. */
    public function faqShort(ServerRequestInterface $request): ResponseInterface
    {
        return $this->redirect($this->urls->route('frequently-asked-questions', [], $this->locale($request)), 301);
    }

    /** Retired aggregate /portfolio: 301 to the development case studies. */
    public function portfolioRedirect(ServerRequestInterface $request): ResponseInterface
    {
        return $this->redirect($this->urls->route('development/case-studies', [], $this->locale($request)), 301);
    }

    public function blogPost(ServerRequestInterface $request, string $slug = ''): ResponseInterface
    {
        // The archive shares the /blog/{slug} route (slug 'archive') to avoid a static-versus-dynamic
        // routing conflict.
        if ($slug === 'archive') {
            return $this->html($this->view->render('theme.blog.archive', $this->pageData($request, 'blog', [
                'section' => 'neutral',
                'pageTitle' => 'blog.archive_heading', 'titleContext' => 'navigation.blog',
                'metaDescription' => $this->translator->translate('seo.blog_archive'),
                'metaRobots' => 'noindex, follow',
                'ogType' => 'website',
                'years' => [],
                'sectionBar' => ['world' => 'navigation.blog', 'tagline' => 'blog.archive_crumb', 'links' => $this->generalSectionLinks($this->locale($request))],
            ], breadcrumbKey: 'navigation.blog', pageNode: ['@type' => 'CollectionPage', 'name' => 'Blog archive'])));
        }

        return $this->articleDetailResponse($request, $slug, null, $this->articles);
    }
}
