<?php

declare(strict_types=1);

namespace App\Controller;

use App\Repository\ClientRepositoryInterface;
use App\Repository\GalleryRepositoryInterface;
use App\Repository\ProjectRepositoryInterface;
use App\Support\Deliveries;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Pulsar\Config\I18nConfig;
use Pulsar\I18n\Locale\LocalizedUrlGenerator;
use Pulsar\I18n\TranslatorInterface;
use Pulsar\View\Engine\TemplateEngineInterface;

/**
 * Clients are world-agnostic: one listing /clients and one canonical page /clients/{slug}, because a client
 * can have work in several worlds. The page lists all of it flat; the old per-world client URLs 301 here.
 */
final readonly class ClientsController extends PageController
{
    public function __construct(
        TemplateEngineInterface $view,
        LocalizedUrlGenerator $urls,
        TranslatorInterface $translator,
        I18nConfig $i18n,
        private ClientRepositoryInterface $clients,
        private ProjectRepositoryInterface $projects,
        private GalleryRepositoryInterface $galleries,
    ) {
        parent::__construct($view, $urls, $translator, $i18n);
    }

    public function index(ServerRequestInterface $request): ResponseInterface
    {
        $locale = $this->locale($request);

        $bySector = [];
        foreach ($this->clients->all($locale) as $client) {
            $bySector[$client->sector ?? ''][] = $client;
        }
        ksort($bySector);
        foreach ($bySector as &$sectorClients) {
            usort($sectorClients, static fn (object $a, object $b): int => strcasecmp($a->name, $b->name));
        }
        unset($sectorClients);

        return $this->html($this->view->render('theme.clients.index', $this->pageData($request, 'clients', [
            'section' => 'neutral',
            'pageTitle' => 'navigation.clients',
            'metaDescription' => $this->translator->translate('seo.clients'),
            'ogType' => 'website',
            'ogImage' => '/assets/og/default.png',
            'scripts' => ['/assets/spotlight.min.js'],
            'clientsUrl' => $this->urls->route('clients', [], $locale),
            'bySector' => $bySector,
        ], indexKeys: ['bySector'], breadcrumbKey: 'navigation.clients', pageNode: [
            '@type' => 'CollectionPage',
            'name' => $this->translator->translate('navigation.clients'),
        ])));
    }

    public function detail(ServerRequestInterface $request, string $slug = ''): ResponseInterface
    {
        $locale = $this->locale($request);
        $client = $this->clients->find($slug, $locale);

        if ($client === null) {
            return $this->html($this->view->render('errors.404', ['status' => 404, 'statusPhrase' => 'Not Found']), 404);
        }

        // Cap the <title> name so a very long client name stays under ~60 chars once the
        // context and brand are appended. The H1 keeps the full name.
        $titleName = mb_strlen($client->name) > 34
            ? rtrim((string) preg_replace('/\s+\S*$/u', '', mb_substr($client->name, 0, 34)))
            : $client->name;

        // Photo deliveries come from the curated registry, not the database.
        $deliveries = [];
        $clientCover = null;
        foreach (Deliveries::byClient($slug) as $deliverySlug => $delivery) {
            $frames = Deliveries::frames($delivery);
            $coverFrame = $delivery['coverFrame'] ?? 1;
            $ficheCoverFrame = $delivery['ficheCoverFrame'] ?? 0;
            $dir = $delivery['dir'];
            $lead = $delivery['lead'];
            // The registry is curated code: a malformed entry fails loudly, never renders half a card.
            if (!is_int($coverFrame) || !is_int($ficheCoverFrame) || !is_string($dir) || !is_array($lead)) {
                throw new \UnexpectedValueException('Delivery ' . $deliverySlug . ' has a malformed registry entry.');
            }
            $cover = $frames[$coverFrame - 1] ?? $frames[0] ?? null;
            // The first delivery naming a page cover frame supplies the banner.
            $banner = $frames[$ficheCoverFrame - 1] ?? null;
            if ($clientCover === null && $banner !== null) {
                $clientCover = ['src' => $dir . '/' . self::frameFile($banner), 'width' => $banner['width'], 'height' => $banner['height']];
            }
            $deliveries[] = [
                'url' => $this->urls->route('photography/deliveries.detail', ['slug' => $deliverySlug], $locale),
                'ref' => $delivery['ref'],
                'year' => $delivery['year'],
                'count' => count($frames),
                'lead' => $lead[$locale] ?? $lead['en'],
                'cover' => $cover !== null ? $dir . '/' . self::frameFile($cover) : null,
            ];
        }

        return $this->html($this->view->render('theme.clients.detail', $this->pageData($request, 'clients.detail', [
            'section' => 'neutral',
            'pageTitle' => $titleName, 'titleContext' => 'navigation.clients',
            // The summary is the on-page intro (can run long); clamp only the <meta>
            // copy to the SERP width, leaving the on-page summary untouched.
            'metaDescription' => $this->metaClamp($client->summary ?? $client->sector),
            'ogType' => 'profile',
            // The build generates a localized social card for every seeded client.
            'ogImage' => '/assets/og/client_' . $slug . '.' . $locale . '.png',
            'scripts' => ['/assets/spotlight.min.js'],
            // Quote styles shared with the city pages, for the review block.
            'styles' => ['/assets/local-seo.min.css'],
            'client' => $client,
            'clientReviews' => \App\Support\Testimonials::forClient($this->translator, $slug),
            'clientProjects' => $this->projects->byClient($slug, $locale),
            'clientGalleries' => $this->galleries->byClient($slug, $locale),
            'clientDeliveries' => $deliveries,
            'clientCover' => $clientCover,
            'clientsUrl' => $this->urls->route('clients', [], $locale),
            'caseStudiesUrl' => $this->urls->route('development/case-studies', [], $locale),
            'galleriesUrl' => $this->urls->route('photography/galleries', [], $locale),
        ], params: ['slug' => $slug], breadcrumbKey: 'navigation.clients', pageNode: [
            // ProfilePage, not a bare Organization: the auto-filled WebPage properties
            // (url/isPartOf/inLanguage/about) are only valid on a page type. The
            // client organisation is the mainEntity.
            '@type' => 'ProfilePage',
            'name' => $client->name,
            'mainEntity' => array_filter([
                '@type' => 'Organization',
                'name' => $client->name,
                'logo' => $client->logoImage !== null ? $this->baseUrl($request) . $client->logoImage : null,
            ]),
        ])));
    }

    /**
     * The frame's base file name from the generated manifest.
     *
     * @param array<string, mixed> $frame
     */
    private static function frameFile(array $frame): string
    {
        $file = $frame['file'];
        if (!is_string($file)) {
            throw new \UnexpectedValueException('A delivery frame file name must be a string.');
        }

        return $file;
    }
}
