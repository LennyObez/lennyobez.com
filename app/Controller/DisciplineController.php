<?php

declare(strict_types=1);

namespace App\Controller;

use App\Support\Disciplines;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

/**
 * Explore world: one detail page per outdoor discipline. The {slug} differs per locale, so it is resolved
 * against any locale's slug and canonical + hreflang are built manually from the per-locale slugs (a
 * params-based localized URL would reuse the request slug in every locale).
 */
final readonly class DisciplineController extends PageController
{
    /** Explicit trail Home > Explore > {discipline}: the route key would otherwise derive a middle crumb
     *  pointing at /explore/disciplines, which has no landing page. */
    private const array BREADCRUMB_ANCESTORS = [
        ['key' => 'explore', 'label' => 'navigation.explore'],
    ];

    public function show(ServerRequestInterface $request, string $slug = ''): ResponseInterface
    {
        $id = Disciplines::resolveId($slug);

        if ($id === null) {
            return $this->html($this->view->render('errors.404', ['status' => 404, 'statusPhrase' => 'Not Found']), 404);
        }

        $locale = $this->locale($request);
        $base = $this->baseUrl($request);

        // 'explore/disciplines' is a slug-prefix key in config/i18n.php with no route, so the
        // generator localizes it through the slug registry; the per-locale discipline slug
        // is appended manually.
        $localeUrls = [];
        foreach ($this->i18n->supportedLocales as $loc) {
            $localeUrls[$loc] = $this->urls->route('explore/disciplines', [], $loc)
                . '/' . Disciplines::slug($id, $loc);
        }
        $seo = $this->seoExplicit($request, $localeUrls[$locale], $localeUrls);

        $discipline = Disciplines::viewModel($this->translator, $id, $locale);

        // The other disciplines in fixed order; the NN index skips the current one, as designed.
        $disciplinesPrefix = $this->urls->route('explore/disciplines', [], $locale);
        $others = [];
        foreach (Disciplines::ids() as $otherId) {
            if ($otherId === $id) {
                continue;
            }
            $others[] = [
                'no' => Disciplines::index($otherId),
                'name' => Disciplines::name($otherId, $locale),
                'href' => $disciplinesPrefix . '/' . Disciplines::slug($otherId, $locale),
            ];
        }

        // Plain WebPage node whose subject is the site's Person entity.
        $pageNode = [
            '@type' => 'WebPage',
            'name' => $discipline['name'],
            'about' => ['@id' => $base . '/#lenny'],
        ];

        $data = $this->pageData($request, 'explore/disciplines.detail', [
            'section' => 'explore',
            // A held discipline (content not complete yet) stays noindex; Disciplines::isHeld
            // is shared with SitemapController so the two never disagree.
            'metaRobots' => Disciplines::isHeld($id) ? 'noindex, follow' : 'index, follow',
            'pageTitle' => $discipline['name'], 'titleContext' => 'navigation.explore',
            'metaDescription' => $discipline['meta'],
            'ogType' => 'website',
            // Per-discipline OG card when the build generated one, else the explore world card.
            'ogImage' => is_file(public_path('assets/og/discipline_' . $id . '.' . $locale . '.png'))
                ? '/assets/og/discipline_' . $id . '.' . $locale . '.png'
                : '/assets/og/explore.png',
            'styles' => ['/assets/discipline.min.css'],
            'scripts' => ['/assets/spotlight.min.js'],
            'discipline' => $discipline,
            'others' => $others,
            'contactUrl' => $this->urls->route('contact', [], $locale),
            'servicesUrl' => $this->urls->route('explore/services', [], $locale),
            'locationsUrl' => $this->urls->route('explore/locations', [], $locale),
            'gearUrl' => $this->urls->route('explore/gear', [], $locale),
            'sectionBar' => ['world' => 'navigation.explore', 'tagline' => 'sectionbar.explore_index', 'links' => $this->worldSectionLinks('explore', $locale)],
        ], params: ['slug' => $slug], breadcrumbKey: $discipline['name'], pageNode: $pageNode, breadcrumbAncestors: self::BREADCRUMB_ANCESTORS);

        // Replace the params-based SEO and JSON-LD with the manual per-locale bundle so every
        // URL carries each language's own slug.
        $data = [...$data, ...$seo];
        $data['jsonLd'] = $this->structuredData(
            $request,
            'explore/disciplines.detail',
            $seo['canonicalUrl'],
            $discipline['name'],
            $pageNode,
            breadcrumbAncestors: self::BREADCRUMB_ANCESTORS,
        );

        return $this->html($this->view->render('theme.explore.discipline', $data));
    }
}
