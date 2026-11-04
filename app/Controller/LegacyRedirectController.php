<?php

declare(strict_types=1);

namespace App\Controller;

use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Pulsar\Http\Message\Response;
use Pulsar\I18n\Locale\LocalizedUrlGenerator;
use Pulsar\View\Engine\TemplateEngineInterface;

use function in_array;
use function is_string;
use function ltrim;
use function strtolower;
use function trim;

/**
 * Permanent redirects for URLs of earlier versions of the site that search engines still request. The .php
 * catch-all is registered last, so every real route wins first; only an explicit /index.php request reaches
 * it, and a 301 to / is right for that duplicate.
 */
final readonly class LegacyRedirectController
{
    /**
     * Known legacy paths (lowercase, no leading slash) => [route key, locale].
     * The old site was French-only, so its equivalents live under /fr.
     */
    private const array MAP = [
        'politique-confidentialite.php' => ['privacy', 'fr'],
        'mentions-legales.php' => ['legal', 'fr'],
    ];

    /**
     * Renamed non-.php paths => [route key, locale]. Keyed without the locale prefix, which the i18n
     * layer strips before routing, so the locale is pinned per entry: each retired slug existed in
     * one language only.
     */
    private const array PATHS = [
        'plan-de-site' => ['sitemap', 'fr'],
    ];

    /**
     * Old /case-studies/{slug} slugs that survived unchanged as projects under
     * /development/case-studies/{slug}.
     *
     * @var list<string>
     */
    private const array LEGACY_CASE_PROJECTS = [
        'esn-water-polo',
        'ghostrace',
        'ladies-league',
        'les-boucles-ardennaises',
        'thares-team-trail',
        'transardenne-biking-heroes',
    ];

    /**
     * Retired case-study slug => the project slug that now carries the work.
     * Only unambiguous renames belong here.
     *
     * @var array<string, string>
     */
    private const array LEGACY_CASE_RENAMED = [
        'visitardenne' => 'visit-ardenne',
        'la-station' => 'identite-lastation',
        'turbo-tri-team' => 'kit-turbo',
    ];

    /**
     * Retired case-study slug => the client page that now lists the same engagement: the closest live
     * equivalent, and a far better 301 target than the index.
     *
     * @var array<string, string>
     */
    private const array LEGACY_CASE_CLIENTS = [
        'b-immobilier' => 'b-immobilier',
        'bnp-paribas-fortis' => 'bnp-paribas-fortis',
        'century-21' => 'century-21',
        'challenge-triplettes-des-4-vallees' => 'triplettes-des-4-vallees',
        'chr-huy' => 'chr-huy',
        'cycles-muselle' => 'cycles-muselle',
        'exki' => 'exki',
        'fn-herstal' => 'fn-herstal',
        'kuleuven' => 'ku-leuven',
        // The company renamed itself.
        'lakasa' => 'lokaloo',
        'lampiris' => 'lampiris',
        'liege-mosan' => 'liege-mosan',
        'little-bear' => 'little-bear-belgium',
        'multiburo' => 'multiburo',
        'studiose' => 'studiose',
        'triathliege' => 'triathliege',
        // The former dealership was taken over by this client, whose page carries the work.
        'volvo' => 'scandia',
        // The old study covered the university's sports department.
        'ucl-sports' => 'uclouvain',
        'union-professionnelle-logopedes-francophones' => 'uplf',
        'van-den-eede' => 'van-den-eede',
        'wingsgo' => 'wingsgo',
        'ynnovasport-be' => 'ynnovasports',
    ];

    public function __construct(
        private LocalizedUrlGenerator $urls,
        private TemplateEngineInterface $view,
    ) {}

    public function redirect(ServerRequestInterface $request, string $legacyPath = ''): ResponseInterface
    {
        $path = strtolower(ltrim($legacyPath, '/'));

        if (isset(self::MAP[$path])) {
            [$key, $locale] = self::MAP[$path];

            return Response::redirect($this->urls->route($key, [], $locale), 301);
        }

        return Response::redirect('/', 301);
    }

    /**
     * 301 for a retired non-.php path (see PATHS). Unlike redirect() there is no
     * catch-all fallback: the route constraint lists the known paths, so anything
     * else must keep 404ing rather than be swept to the home page.
     */
    public function path(ServerRequestInterface $request, string $retiredPath = ''): ResponseInterface
    {
        $path = strtolower(trim($retiredPath, '/'));

        if (!isset(self::PATHS[$path])) {
            return Response::html(
                $this->view->render('errors.404', ['status' => 404, 'statusPhrase' => 'Not Found']),
                404,
            );
        }

        [$key, $locale] = self::PATHS[$path];

        return Response::redirect($this->urls->route($key, [], $locale), 301);
    }

    /**
     * 301 for the old /case-studies/{slug}: a project that kept its slug, an unambiguous rename, then the
     * client page. Anything else goes to the index rather than a guess, since a confident 301 to the
     * wrong study is worse than a list; intermediaries have no public page, so they land there too.
     */
    public function caseStudy(ServerRequestInterface $request, string $slug = ''): ResponseInterface
    {
        $slug = strtolower(trim($slug, '/'));
        $locale = $this->localeOf($request);
        $index = $this->urls->route('development/case-studies', [], $locale);

        if (in_array($slug, self::LEGACY_CASE_PROJECTS, true)) {
            return Response::redirect($index . '/' . $slug, 301);
        }

        if (isset(self::LEGACY_CASE_RENAMED[$slug])) {
            return Response::redirect($index . '/' . self::LEGACY_CASE_RENAMED[$slug], 301);
        }

        if (isset(self::LEGACY_CASE_CLIENTS[$slug])) {
            return Response::redirect(
                $this->urls->route('clients', [], $locale) . '/' . self::LEGACY_CASE_CLIENTS[$slug],
                301,
            );
        }

        return Response::redirect($index, 301);
    }

    /**
     * Feed readers ask for the conventional /feed; the feed lives at /feed.xml. The feed route is
     * locale-agnostic, so no locale resolution is needed.
     */
    public function feed(): ResponseInterface
    {
        return Response::redirect('/feed.xml', 301);
    }

    /**
     * The locale prefix the i18n layer strips before routing; null (the default locale) for an
     * unprefixed legacy URL.
     */
    private function localeOf(ServerRequestInterface $request): ?string
    {
        $prefix = $request->getAttribute('_locale_prefix');

        return is_string($prefix) && $prefix !== '' ? $prefix : null;
    }

    /**
     * 410 Gone for paths left by a previous install (old language prefixes, shop and tag pages): a 410
     * drops them from search indexes faster than a 404. Only paths no real route matched reach it.
     */
    public function gone(): ResponseInterface
    {
        return Response::html(
            $this->view->render('errors.410', ['status' => 410, 'statusPhrase' => 'Gone']),
            410,
        );
    }
}
