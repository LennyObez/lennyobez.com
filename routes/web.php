<?php

declare(strict_types=1);

use App\Controller\ClientsController;
use App\Controller\DevelopmentController;
use App\Controller\ExploreController;
use App\Controller\HomeController;
use App\Controller\PhotographyController;
use App\Controller\ContactController;
use App\Controller\DisciplineController;
use App\Controller\NewsletterController;
use App\Controller\PhotoBookingController;
use App\Controller\QuoteController;
use App\Controller\FeedController;
use App\Controller\SitemapController;
use App\Controller\SitePagesController;
use App\Controller\StatusController;
use Pulsar\Container\ContainerInterface;
use Pulsar\Http\Method;
use Pulsar\Routing\Route;
use Pulsar\Routing\RouterInterface;

// Routes use the English key path only: the locale middlewares rewrite /fr/developpement
// to /development before routing, so one route serves every locale (slugs: config/i18n.php).
// Routes are named after their key (exceptions say why) so @route builds localized URLs.

// ProjectRouteLoader includes this file with $container in scope, so bindings run once.
/** @var ContainerInterface $container */

// Content repositories: interface -> PostgreSQL implementation. The container
// autowires each impl's ConnectionManagerInterface dependency by reflection.
$container->bind(\App\Repository\ClientRepositoryInterface::class, \App\Repository\Pg\PgClientRepository::class);
$container->bind(\App\Repository\OssRepositoryInterface::class, \App\Repository\Pg\PgOssRepository::class);
$container->bind(\App\Repository\GearRepositoryInterface::class, \App\Repository\Pg\PgGearRepository::class);
$container->bind(\App\Repository\LocationRepositoryInterface::class, \App\Repository\Pg\PgLocationRepository::class);
$container->bind(\App\Repository\GalleryRepositoryInterface::class, \App\Repository\Pg\PgGalleryRepository::class);
$container->bind(\App\Repository\AppointmentRepositoryInterface::class, \App\Repository\Pg\PgAppointmentRepository::class);
$container->bind(\App\Repository\NewsletterRepositoryInterface::class, \App\Repository\Pg\PgNewsletterRepository::class);

// Projects and articles are the read-heavy repositories, so they get a caching decorator.
// The `content` pool comes from the cache manager: the default pool's JSON serializer cannot
// store these objects. Any cache failure yields a pass-through: latency, never an outage.
$contentCache = static function (\Pulsar\Container\ContainerInterface $c): \App\Cache\ContentCache {
    if (!$c->has(\Pulsar\Cache\Application\CacheManagerInterface::class)) {
        return new \App\Cache\ContentCache(null);
    }

    $manager = $c->get(\Pulsar\Cache\Application\CacheManagerInterface::class);

    try {
        return new \App\Cache\ContentCache($manager->tagged('content'), \App\Cache\ContentCache::releaseNamespace(base_path()));
    } catch (\Throwable) {
        return new \App\Cache\ContentCache(null);
    }
};

// Comparison entries are private content kept outside the repository; without them the catalog is empty.
$container->bind(
    \App\Support\CompetitorCatalog::class,
    static fn (): \App\Support\CompetitorCatalog => \App\Support\CompetitorCatalog::load(base_path('storage/content/competitors')),
);

$container->bind(
    \App\Repository\ProjectRepositoryInterface::class,
    static fn (\Pulsar\Container\ContainerInterface $c): \App\Repository\ProjectRepositoryInterface
        => new \App\Repository\Cached\CachedProjectRepository(
            new \App\Repository\Pg\PgProjectRepository($c->get(\Pulsar\Database\ConnectionManagerInterface::class)),
            $contentCache($c),
        ),
);

$container->bind(
    \App\Repository\ArticleRepositoryInterface::class,
    static fn (\Pulsar\Container\ContainerInterface $c): \App\Repository\ArticleRepositoryInterface
        => new \App\Repository\Cached\CachedArticleRepository(
            new \App\Repository\Pg\PgArticleRepository($c->get(\Pulsar\Database\ConnectionManagerInterface::class)),
            $contentCache($c),
        ),
);

// Public forms: 10 posts/hour per IP, enough for a human retrying, not for a bot flood.
// Cache-backed (shared across workers, fails open) when a cache is bound, in-memory otherwise.
// The limits stay explicit: the framework defaults would silently allow 60 per minute.
$container->instance(
    \Pulsar\Http\RateLimit\RateLimiterInterface::class,
    $container->has(\Psr\SimpleCache\CacheInterface::class)
        ? new \Pulsar\Http\RateLimit\CacheRateLimiter(
            $container->get(\Psr\SimpleCache\CacheInterface::class),
            maxAttempts: 10,
            windowSeconds: 3600,
        )
        : new \Pulsar\Http\RateLimit\RateLimiter(maxAttempts: 10, windowSeconds: 3600),
);

// The container does not autowire unregistered concretes, so TimeTrap must be bound here or
// its controllers fail with "No binding found". Without a master key it degrades to a no-op
// rather than breaking the forms.
if ($container->has(\Pulsar\Security\Crypto\HmacInterface::class)) {
    $container->instance(\App\Security\TimeTrap::class, new \App\Security\TimeTrap(
        $container->get(\Pulsar\Security\Crypto\HmacInterface::class),
        $container->has(\Pulsar\Security\Crypto\MasterKey::class)
            ? $container->get(\Pulsar\Security\Crypto\MasterKey::class)
            : null,
    ));
}

// The embedded newsletter form gets its CSRF and time-trap tokens from this composer, so no
// page controller has to inject them. Without an HMAC key the form renders with no time-trap token.
$container->get(\Pulsar\View\Engine\TemplateEngineInterface::class)->composer(
    'theme.partials.newsletter',
    new \App\View\NewsletterFormComposer(
        $container->get(\Pulsar\Security\Csrf\CsrfTokenManagerInterface::class),
        $container->has(\App\Security\TimeTrap::class)
            ? $container->get(\App\Security\TimeTrap::class)
            : null,
    ),
);

// Error pages have no controller; this composer gives them the localized header and footer.
$container->get(\Pulsar\View\Engine\TemplateEngineInterface::class)->composer(
    'errors.*',
    new \App\View\ErrorPagesComposer(
        $container->get(\Pulsar\I18n\TranslatorInterface::class),
        $container->get(\Pulsar\I18n\Locale\LocalizedUrlGenerator::class),
    ),
);

// Footer status pill: the day's worst recorded status from the /status history, briefly cached.
// On any database or cache failure it shows a neutral label, never a fabricated green.
$container->get(\Pulsar\View\Engine\TemplateEngineInterface::class)->composer(
    'theme.partials.footer',
    new \App\View\FooterStatusComposer(
        $container->get(\Pulsar\Database\ConnectionManagerInterface::class),
        $container->has(\Psr\SimpleCache\CacheInterface::class)
            ? $container->get(\Psr\SimpleCache\CacheInterface::class)
            : null,
    ),
);

// Entity-encoded mailto:/tel: links for every view: clickable without JavaScript, yet opaque
// to naive harvesters. The email address is deliberately absent from the JSON-LD.
$container->get(\Pulsar\View\Engine\TemplateEngineInterface::class)
    ->share('contact', \App\Support\Contact::links());

return static function (RouterInterface $router): void {
    $router->get('/', [HomeController::class, 'index'], 'home');

    // Development world
    $router->get('/development', [DevelopmentController::class, 'index'], 'development');
    $router->get('/development/case-studies', [DevelopmentController::class, 'projects'], 'development/case-studies');
    $router->get('/development/case-studies/{slug}', [DevelopmentController::class, 'projectDetail'], 'development/case-studies.detail');
    $router->get('/development/clients', [DevelopmentController::class, 'clients'], 'development/clients');
    $router->get('/development/clients/{slug}', [DevelopmentController::class, 'clientDetail'], 'development/clients.detail');
    $router->get('/development/open-source', [DevelopmentController::class, 'openSource'], 'development/open-source');
    $router->get('/development/services', [DevelopmentController::class, 'services'], 'development/services');
    // Local-SEO city pages: the {slug} matches any locale's slug in App\Support\ServiceAreas,
    // so canonical and hreflang are built manually (the slug itself differs per locale).
    $router->get('/development/services/{slug}', [DevelopmentController::class, 'serviceArea'], 'development/services.area');
    // The name differs from the keyword-rich path on purpose: @route('development/migration')
    // call sites keep resolving, and URLs are localized from the path key in config/i18n.php.
    $router->get('/development/free-migration', [DevelopmentController::class, 'migration'], 'development/migration');
    // National pillar page (silo head): links down to the 12 city satellites.
    $router->get('/development/web-developer-belgium', [DevelopmentController::class, 'belgium'], 'development/belgium');
    // Comparison pages: the slug of any locale resolves; the constant /alternatives segment avoids collisions.
    $router->get('/development/alternatives/{slug}', [DevelopmentController::class, 'competitorAlt'], 'development/alternatives');
    $router->get('/development/support', [DevelopmentController::class, 'support'], 'development/support');
    $router->get('/development/stack', [DevelopmentController::class, 'stack'], 'development/stack');
    $router->get('/development/tech-stack', [DevelopmentController::class, 'techStack'], 'development/tech-stack');
    $router->get('/development/uses', [DevelopmentController::class, 'uses'], 'development/uses');
    // The `web` group starts the session the embedded newsletter form's CSRF token needs
    // (CsrfMiddleware skips GET).
    $router->add(new Route(methods: [Method::GET], path: '/development/articles', handler: [DevelopmentController::class, 'articles'], name: 'development/articles', middleware: ['web']));
    $router->add(new Route(methods: [Method::GET], path: '/development/articles/{slug}', handler: [DevelopmentController::class, 'articleDetail'], name: 'development/articles.detail', middleware: ['web']));

    // Photography world
    $router->get('/photography', [PhotographyController::class, 'index'], 'photography');
    $router->get('/photography/portfolio', [PhotographyController::class, 'portfolio'], 'photography/portfolio');
    $router->get('/photography/clients', [PhotographyController::class, 'clients'], 'photography/clients');
    $router->get('/photography/galleries', [PhotographyController::class, 'galleries'], 'photography/galleries');
    $router->get('/photography/behind-the-scenes', [PhotographyController::class, 'behindTheScenes'], 'photography/behind-the-scenes');
    $router->get('/photography/services', [PhotographyController::class, 'services'], 'photography/services');
    // Local-SEO city pages, same slug mechanics as the development ones above.
    $router->get('/photography/services/{slug}', [PhotographyController::class, 'serviceArea'], 'photography/services.area');
    // `web` group: session for the newsletter form's CSRF token (see development).
    $router->add(new Route(methods: [Method::GET], path: '/photography/articles', handler: [PhotographyController::class, 'articles'], name: 'photography/articles', middleware: ['web']));
    $router->add(new Route(methods: [Method::GET], path: '/photography/articles/{slug}', handler: [PhotographyController::class, 'articleDetail'], name: 'photography/articles.detail', middleware: ['web']));
    // Client-delivery registry: the public, indexed record of one photo delivery
    // (frames + EXIF readouts + the licence that travels with them). One page per ref.
    $router->get('/photography/deliveries/{slug}', [PhotographyController::class, 'delivery'], 'photography/deliveries.detail');

    // Explore world
    $router->get('/explore', [ExploreController::class, 'index'], 'explore');
    $router->get('/explore/portfolio', [ExploreController::class, 'portfolio'], 'explore/portfolio');
    $router->get('/explore/clients', [ExploreController::class, 'clients'], 'explore/clients');
    $router->get('/explore/locations', [ExploreController::class, 'locations'], 'explore/locations');
    $router->get('/explore/gear', [ExploreController::class, 'gear'], 'explore/gear');
    // `web` group: session for the newsletter form's CSRF token (see development).
    $router->add(new Route(methods: [Method::GET], path: '/explore/articles', handler: [ExploreController::class, 'articles'], name: 'explore/articles', middleware: ['web']));
    $router->add(new Route(methods: [Method::GET], path: '/explore/articles/{slug}', handler: [ExploreController::class, 'articleDetail'], name: 'explore/articles.detail', middleware: ['web']));
    $router->get('/explore/services', [ExploreController::class, 'services'], 'explore/services');
    // One template per outdoor activity, same slug mechanics as the city pages (App\Support\Disciplines).
    // Pages are noindex until they carry real content and stay out of the sitemap. The prefix has
    // no landing route; it is a slug-prefix key in config/i18n.php so localized URLs resolve.
    $router->get('/explore/disciplines/{slug}', [DisciplineController::class, 'show'], 'explore/disciplines.detail');

    // Cross-cutting static pages (neutral)
    $router->get('/about', [SitePagesController::class, 'about'], 'about');
    $router->get('/colophon', [SitePagesController::class, 'colophon'], 'colophon');
    $router->get('/legal', [SitePagesController::class, 'legal'], 'legal');
    $router->get('/terms-of-sale', [SitePagesController::class, 'termsOfSale'], 'terms-of-sale');
    $router->get('/accessibility', [SitePagesController::class, 'accessibility'], 'accessibility');
    $router->get('/privacy', [SitePagesController::class, 'privacy'], 'privacy');
    $router->get('/sitemap', [SitePagesController::class, 'sitemap'], 'sitemap');
    // `web` group: session for the newsletter form's CSRF token (the embedded
    // subscribe form on the blog index and each post; CsrfMiddleware skips GET).
    $router->add(new Route(methods: [Method::GET], path: '/blog', handler: [SitePagesController::class, 'blog'], name: 'blog', middleware: ['web']));
    $router->add(new Route(methods: [Method::GET], path: '/blog/{slug}', handler: [SitePagesController::class, 'blogPost'], name: 'blog.post', middleware: ['web']));

    $router->get('/testimonials', [SitePagesController::class, 'testimonials'], 'testimonials');
    $router->get('/service-areas', [SitePagesController::class, 'serviceAreas'], 'service-areas');
    $router->get('/press', [SitePagesController::class, 'press'], 'press');

    // FAQ: long localized canonical with a short /faq alias that 301s to it. The questions
    // render visibly with their FAQPage JSON-LD on the same URL.
    $router->get('/frequently-asked-questions', [SitePagesController::class, 'faq'], 'frequently-asked-questions');
    $router->get('/faq', [SitePagesController::class, 'faqShort'], 'faq.redirect');

    // Legacy aggregate /portfolio (page removed) -> 301 to the dev case studies.
    $router->get('/portfolio', [SitePagesController::class, 'portfolioRedirect'], 'portfolio');


    // Clients are NEUTRAL: one listing + one canonical fiche per client. Per-world
    // client URLs 301 here (see the world controllers' clients/clientDetail).
    $router->get('/clients', [ClientsController::class, 'index'], 'clients');
    $router->get('/clients/{slug}', [ClientsController::class, 'detail'], 'clients.detail');

    $router->get('/status', [StatusController::class, 'index'], 'status');

    // GET joins the `web` group so the CSRF token exists at render; POST validates it in-controller
    // for a localized re-render. Router::get/post take no middleware, hence Route objects.
    $router->add(new Route(methods: [Method::GET], path: '/contact', handler: [ContactController::class, 'show'], name: 'contact', middleware: ['web']));
    $router->add(new Route(methods: [Method::POST], path: '/contact', handler: [ContactController::class, 'submit'], name: 'contact.submit', middleware: ['headers', 'session']));

    // Strict double opt-in (GDPR); CSRF is validated in-controller like the other forms.
    // Confirm and unsubscribe are plain email links (no session); unsubscribe deletes the row.
    $router->add(new Route(methods: [Method::POST], path: '/newsletter/subscribe', handler: [NewsletterController::class, 'subscribe'], name: 'newsletter.subscribe', middleware: ['headers', 'session']));
    $router->get('/newsletter/confirm/{token}', [NewsletterController::class, 'confirm'], 'newsletter.confirm');
    $router->get('/newsletter/unsubscribe/{token}', [NewsletterController::class, 'unsubscribe'], 'newsletter.unsubscribe');

    // Plans hub and live quote calculator. The names stay `quote` so @route('quote') call sites
    // resolve; localized slugs follow the `development/plans` path key in config/i18n.php.
    $router->add(new Route(methods: [Method::GET], path: '/development/plans', handler: [QuoteController::class, 'show'], name: 'quote', middleware: ['web']));
    $router->add(new Route(methods: [Method::POST], path: '/development/plans', handler: [QuoteController::class, 'submit'], name: 'quote.submit', middleware: ['headers', 'session']));

    // Former quote URL: 301 to plans in the matching locale. Its localized slugs stay under the
    // `development/quote` key in config/i18n.php so they redirect too.
    $router->get('/development/quote', [QuoteController::class, 'redirectToPlans'], 'quote.redirect');

    // One page holds the live estimator and the enquiry form; the POST carries the estimate.
    $router->add(new Route(methods: [Method::GET], path: '/photography/quote', handler: [PhotoBookingController::class, 'quote'], name: 'photography/quote', middleware: ['web']));
    $router->add(new Route(methods: [Method::POST], path: '/photography/quote', handler: [PhotoBookingController::class, 'quoteSubmit'], name: 'photography/quote.submit', middleware: ['headers', 'session']));

    // /sitemap.xml indexes one child sitemap per silo. The children are static routes: a segment
    // mixing a literal and a {param} lands in a router bucket no request reaches (a bogus 405).
    // SitemapController::silo derives the silo from the path.
    $router->get('/sitemap.xml', [SitemapController::class, 'index'], 'sitemap.xml');
    foreach (['core', 'development', 'photography', 'explore'] as $sitemapSilo) {
        $router->get('/sitemap-' . $sitemapSilo . '.xml', [SitemapController::class, 'silo'], 'sitemap-' . $sitemapSilo . '.xml');
    }
    $router->get('/feed.xml', [FeedController::class, 'index'], 'feed.xml');
    // Social cards of the comparison pages, served from the private content directory.
    $router->get('/media/competitors/{file}', [\App\Controller\CompetitorCardController::class, 'show'], 'media.competitor-card');

    // .php URLs of the previous site still indexed by search engines: 301 to their equivalent,
    // else home. Registered last so real routes win; the router only sees explicit /index.php hits.
    $router->add(new Route(
        methods: [Method::GET],
        path: '/{legacyPath}',
        handler: [\App\Controller\LegacyRedirectController::class, 'redirect'],
        name: 'legacy.php',
        constraints: ['legacyPath' => '.+\.php'],
    ));

    // Former flat case-study URLs map slug by slug to /development/case-studies/{slug},
    // not to the index, so each link keeps its target.
    $router->get('/case-studies/{slug}', [\App\Controller\LegacyRedirectController::class, 'caseStudy'], 'legacy.case-studies');

    // Feed readers ask for the conventional /feed; the feed lives at /feed.xml.
    $router->get('/feed', [\App\Controller\LegacyRedirectController::class, 'feed'], 'legacy.feed');

    // Paths this site renamed (the former French sitemap slug). Registered last so live routes
    // win; unlisted paths 404.
    $router->add(new Route(
        methods: [Method::GET],
        path: '/{retiredPath}',
        handler: [\App\Controller\LegacyRedirectController::class, 'path'],
        name: 'legacy.paths',
        constraints: ['retiredPath' => 'plan-de-site/?'],
    ));

    // 410 Gone for a previous install's indexed leftovers: machine-translation prefixes (never
    // fr/nl/de/en), /cart and /tag. Registered last so real routes win; a 410 de-indexes fast.
    $router->add(new Route(
        methods: [Method::GET],
        path: '/{gonePath}',
        handler: [\App\Controller\LegacyRedirectController::class, 'gone'],
        name: 'legacy.gone',
        constraints: ['gonePath' => '(ar|ru|ja|es|it|pt|ko|pl|tr|zh-hans|zh-hant)(/.*)?|cart(/.*)?|([^/]+/)?tag/.+'],
    ));
};
