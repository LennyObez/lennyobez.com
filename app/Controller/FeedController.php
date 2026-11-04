<?php

declare(strict_types=1);

namespace App\Controller;

use App\Repository\ArticleRepositoryInterface;
use App\Support\Contact;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Pulsar\Config\I18nConfig;
use Pulsar\Http\Message\Response;
use Pulsar\I18n\Locale\LocalizedUrlGenerator;
use Pulsar\I18n\TranslatorInterface;

use function array_filter;
use function array_slice;
use function array_values;
use function date;
use function htmlspecialchars;
use function implode;
use function in_array;
use function is_string;
use function rtrim;
use function strcmp;
use function strtotime;
use function time;
use function usort;

use const ENT_QUOTES;
use const ENT_XML1;

/**
 * RSS 2.0 feed of the published articles, per locale: /feed.xml is the default locale, /{locale}/feed.xml
 * each other language. Item links use the same canonical URLs as the sitemap, so the two always agree.
 */
final readonly class FeedController
{
    private const int MAX_ITEMS = 20;

    public function __construct(
        private ArticleRepositoryInterface $articles,
        private LocalizedUrlGenerator $urls,
        private I18nConfig $i18n,
        private TranslatorInterface $translator,
    ) {}

    public function index(ServerRequestInterface $request): ResponseInterface
    {
        // Pin the translator to the URL prefix so the channel text and every item resolve in
        // the feed's language, never a negotiated one.
        $locale = $this->localeFrom($request);
        $this->translator->locale = $locale;
        $base = $this->baseUrl($request);

        // An empty publishedAt marks a draft.
        $items = array_values(array_filter(
            $this->articles->all($locale),
            static fn ($a): bool => $a->publishedAt !== null && $a->publishedAt !== '',
        ));
        usort($items, static fn ($a, $b): int => strcmp((string) $b->publishedAt, (string) $a->publishedAt));
        $items = array_slice($items, 0, self::MAX_ITEMS);

        $self = $base . '/feed.xml';
        $blog = $base . $this->urls->route('blog', [], $locale);
        $title = $this->translator->translate('navigation.blog') . ' · Lenny Obez';
        $lastBuild = $items !== [] ? $this->rfc822((string) $items[0]->publishedAt) : $this->rfc822(date('c'));

        $lines = [
            '<?xml version="1.0" encoding="UTF-8"?>',
            '<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom">',
            '  <channel>',
            '    <title>' . $this->xml($title) . '</title>',
            '    <link>' . $this->xml($blog) . '</link>',
            '    <description>' . $this->xml($this->translator->translate('seo.blog')) . '</description>',
            '    <language>' . $this->xml($locale) . '</language>',
            '    <lastBuildDate>' . $this->xml($lastBuild) . '</lastBuildDate>',
            '    <atom:link href="' . $this->xml($self) . '" rel="self" type="application/rss+xml"/>',
        ];

        foreach ($items as $a) {
            // Canonical item URL: the world silo when the article has a world, else /blog/{slug},
            // never an alias that 301s (same rule as PageController::articleDetailResponse).
            $listing = in_array($a->world, ['development', 'photography', 'explore'], true)
                ? $this->urls->route($a->world . '/articles', [], $locale)
                : $this->urls->route('blog', [], $locale);
            $url = $base . $listing . '/' . $a->slug;
            $desc = ($a->excerpt ?? '') !== '' ? (string) $a->excerpt : (string) ($a->tldr ?? '');
            $lines[] = '    <item>';
            $lines[] = '      <title>' . $this->xml($a->title) . '</title>';
            $lines[] = '      <link>' . $this->xml($url) . '</link>';
            $lines[] = '      <guid isPermaLink="true">' . $this->xml($url) . '</guid>';
            $lines[] = '      <pubDate>' . $this->xml($this->rfc822((string) $a->publishedAt)) . '</pubDate>';
            if ($desc !== '') {
                $lines[] = '      <description>' . $this->xml($desc) . '</description>';
            }
            $lines[] = '    </item>';
        }

        $lines[] = '  </channel>';
        $lines[] = '</rss>';

        return Response::text(implode("\n", $lines) . "\n")
            ->withHeader('Content-Type', 'application/rss+xml; charset=UTF-8');
    }

    /**
     * The render locale from the URL prefix only, as PageController::locale does, so the feed and the
     * pages agree.
     */
    private function localeFrom(ServerRequestInterface $request): string
    {
        $prefix = $request->getAttribute('_locale_prefix');

        if (is_string($prefix) && in_array($prefix, $this->i18n->supportedLocales, true)) {
            return $prefix;
        }

        return $this->i18n->defaultLocale;
    }

    private function rfc822(string $timestamp): string
    {
        $t = strtotime($timestamp);

        return date('D, d M Y H:i:s O', $t !== false ? $t : time());
    }

    private function xml(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_XML1, 'UTF-8');
    }

    private function baseUrl(ServerRequestInterface $request): string
    {
        $uri = $request->getUri();
        $host = $uri->getHost();

        // Foreign hosts consolidate on the canonical origin so the feed never
        // advertises duplicate item URLs on another domain; dev hosts keep host.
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
