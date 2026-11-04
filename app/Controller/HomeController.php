<?php

declare(strict_types=1);

namespace App\Controller;

use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Pulsar\Http\Message\Response;

/**
 * Home hub. A bare "/" is the canonical English home; a visitor who prefers FR/NL/DE gets a courtesy 302
 * to their localized home, while crawlers and English visitors get "/" with no redirect.
 */
final readonly class HomeController extends PageController
{
    public function index(ServerRequestInterface $request): ResponseInterface
    {
        $bareRoot = $this->isBareRoot($request);

        if ($bareRoot) {
            // The language switcher rewrites the locale cookie before navigating, so an explicit
            // English pick wins over the browser preference.
            $preferred = $this->preferredLocale($request);

            if ($preferred !== $this->i18n->defaultLocale) {
                return self::negotiated(
                    Response::redirect($this->urls->route('home', [], $preferred), 302),
                );
            }
        }

        $locale = $this->locale($request);
        $this->applyRenderLocale($locale);

        $seo = $this->seoExplicit(
            $request,
            $this->urls->route('home', [], $locale),
            $this->urls->alternates('home'),
        );
        $nav = $this->navData($request);

        $data = [
            'locale' => $locale,
            // Home bypasses pageData(), so it reads the theme cookie itself.
            'theme' => $this->theme($request),
            'currentPath' => $request->getUri()->getPath(),
            ...$this->ogLocaleData($locale),
            ...$seo,
            'jsonLd' => $this->structuredData($request, 'home', $seo['canonicalUrl'], null, [
                '@type' => ['WebPage', 'ProfilePage'],
                'name' => 'Lenny Obez · senior full-stack developer, photographer, explorer',
                'description' => 'Lenny Obez, based in Huy, Belgium: senior full-stack developer behind national election platforms, professional photographer, and explorer. One mind, three disciplines.',
                'primaryImageOfPage' => $this->baseUrl($request) . '/assets/og/default.png',
                'mainEntity' => ['@id' => $this->baseUrl($request) . '/#lenny'],
            ], extraNodes: [
                // Licensable ImageObject per world photo, mirroring the IPTC each JPG embeds:
                // image search reads both and structured data takes precedence.
                $this->imageLicenseNode(
                    $request,
                    '/assets/images/worlds/development-3000.jpg',
                    $this->translator->translate('home.zone_development_img_alt'),
                    $this->translator->translate('home.zone_development_img_alt'),
                    3000,
                    2000,
                    contentLocation: 'eTeamsys, Boulevard de la Sauvenière 135, 4000 Liège, Belgique',
                    keywords: $this->imgKeywords('home.img_kw_development'),
                    dateCreated: '2022-04-21T12:30:00+02:00',
                    copyrightYear: 2022,
                    camera: 'Canon EOS 550D',
                    lens: 'Canon EF-S 18-55mm f/3.5-5.6 III',
                    exposure: '1/50 s · f/4.5 · ISO 100 · 18 mm',
                ),
                $this->imageLicenseNode(
                    $request,
                    '/assets/images/worlds/photography-3000.jpg',
                    $this->translator->translate('home.zone_photography_img_alt'),
                    $this->translator->translate('home.zone_photography_img_alt'),
                    3000,
                    2000,
                    contentLocation: 'Bassenge (Hesbaye), province de Liège, Belgique',
                    keywords: $this->imgKeywords('home.img_kw_photography'),
                    about: [
                        '@type' => 'Person',
                        'name' => 'Sophie Guiot',
                        'alternateName' => 'Spooky So',
                        'jobTitle' => 'Tatoueuse',
                        'sameAs' => ['https://spookyso.be'],
                    ],
                    dateCreated: '2025-09-17T19:39:00+02:00',
                    copyrightYear: 2025,
                    camera: 'Sony α7 III (ILCE-7M3)',
                    lens: 'Sony FE 28-70mm F3.5-5.6 OSS',
                    exposure: '1/80 s · f/5.6 · ISO 100 · 69 mm',
                ),
                $this->imageLicenseNode(
                    $request,
                    '/assets/images/worlds/explore-3000.jpg',
                    $this->translator->translate('home.zone_explore_img_alt'),
                    $this->translator->translate('home.zone_explore_img_alt'),
                    3000,
                    2500,
                    creditText: 'Antoine Samson (petit.vagabond)',
                    contentLocation: 'Station terrienne de Lessive, Lessive, Namur, Belgique',
                    keywords: $this->imgKeywords('home.img_kw_explore'),
                    // The site's Person is the subject; the photographer is credited above.
                    about: [
                        '@type' => 'Person',
                        '@id' => $this->baseUrl($request) . '/#lenny',
                        'name' => 'Lenny Obez',
                    ],
                    dateCreated: '2024-07-05T00:27:00+02:00',
                    copyrightYear: 2024,
                    camera: 'Nikon D610',
                    lens: 'Tamron SP 15-30mm F2.8 Di VC USD (A012N)',
                    exposure: '20 s · f/2.8 · ISO 500 · 24 mm',
                ),
            ]),
            'navJson' => $this->navJson($request),
            'megaWorlds' => $nav['worlds'],
            'megaLabels' => $nav['labels'],
            'section' => 'neutral',
            'isHome' => true,
            'glow' => 'home',
            'pageClass' => 'hd-frame',
            'mainClass' => '',
            'styles' => ['/assets/home.min.css'],
            'scripts' => ['/assets/home.min.js', '/assets/spectilt.min.js'],
            'metaTitle' => $this->translator->translate('seo.title_home'),
            'metaDescription' => $this->translator->translate('seo.home'),
            'ogType' => 'website',
            // Absolute og:image: social crawlers reject root-relative URLs, and Home bypasses pageData().
            'ogImage' => $this->baseUrl($request) . '/assets/og/home.' . $locale . '.png',
            'sectionBar' => [
                'world' => 'Lenny Obez',
                'tagline' => 'home.location',
                'links' => [
                    ['label' => 'navigation.about', 'href' => $this->urls->route('about', [], $locale)],
                    ['label' => 'navigation.blog', 'href' => $this->urls->route('blog', [], $locale)],
                    ['label' => 'navigation.contact', 'href' => $this->urls->route('contact', [], $locale)],
                ],
            ],
        ];

        $response = $this->html($this->view->render('theme.home', $data));

        if ($bareRoot) {
            $response = self::negotiated($response);
        }

        return $this->withLocaleCookie($response, $locale, $request);
    }

    /**
     * Cache contract for the negotiated "/": its answer depends on Accept-Language and the locale cookie,
     * so a shared cache must never replay one visitor's redirect to a crawler. Vary is added, not set, to
     * keep Accept-Encoding.
     */
    private static function negotiated(ResponseInterface $response): ResponseInterface
    {
        return $response
            ->withAddedHeader('Vary', 'Accept-Language, Cookie')
            ->withHeader('Cache-Control', 'private, no-cache');
    }

    /**
     * Localized ImageObject keywords, stored as one comma-separated string because the i18n catalog does
     * not resolve array values.
     *
     * @return list<string>
     */
    private function imgKeywords(string $key): array
    {
        return array_values(array_filter(array_map(
            'trim',
            explode(',', $this->translator->translate($key)),
        ), static fn (string $k): bool => $k !== ''));
    }
}
