<?php

declare(strict_types=1);

namespace App\View;

use Pulsar\I18n\Locale\LocalizedUrlGenerator;
use Pulsar\I18n\TranslatorInterface;

use function json_encode;

/**
 * The localized navigation model, built from the translator and URL generator only (no database, no
 * request), so regular pages and framework-rendered error pages share one source of truth.
 */
final readonly class Navigation
{
    public function __construct(
        private TranslatorInterface $translator,
        private LocalizedUrlGenerator $urls,
    ) {}

    /**
     * @return array{worlds: list<array<string, mixed>>, pages: list<array<string, string>>, labels: array<string, string>}
     */
    public function build(string $locale): array
    {
        $t = fn (string $key): string => $this->translator->translate($key);
        $url = fn (string $key): string => $this->urls->route($key, [], $locale);

        $worlds = [
            [
                'key' => 'development',
                'dot' => 'dev',
                'href' => $url('development'),
                'label' => $t('navigation.development'),
                'tagline' => $t('navigation.tagline_development'),
                'featured' => [
                    'title' => $t('navigation.featured_development_title'),
                    'blurb' => $t('navigation.featured_development_blurb'),
                    'href' => $url('development/case-studies'),
                ],
                'items' => [
                    ['label' => $t('navigation.overview'), 'sub' => $t('navigation.sub_dev_overview'), 'href' => $url('development')],
                    ['label' => $t('navigation.case_studies'), 'sub' => $t('navigation.sub_projects'), 'href' => $url('development/case-studies')],
                    ['label' => $t('navigation.services'), 'sub' => $t('navigation.sub_services'), 'href' => $url('development/services')],
                    ['label' => $t('navigation.migration'), 'sub' => $t('navigation.sub_migration'), 'href' => $url('development/migration')],
                    ['label' => $t('navigation.support'), 'sub' => $t('navigation.sub_support'), 'href' => $url('development/support')],
                    ['label' => $t('navigation.stack'), 'sub' => $t('navigation.sub_stack'), 'href' => $url('development/stack')],
                    ['label' => $t('navigation.open_source'), 'sub' => $t('navigation.sub_opensource'), 'href' => $url('development/open-source')],
                    // Every world's article hub is linked, so crawlers see a consistent silo
                    // (articles reachable through their parent hub).
                    ['label' => $t('navigation.articles'), 'sub' => $t('navigation.sub_articles'), 'href' => $url('development/articles')],
                    ['label' => $t('navigation.quote'), 'sub' => $t('navigation.sub_quote'), 'href' => $url('quote')],
                ],
            ],
            [
                'key' => 'photography',
                'dot' => 'photo',
                'href' => $url('photography'),
                'label' => $t('navigation.photography'),
                'tagline' => $t('navigation.tagline_photography'),
                'featured' => [
                    'title' => $t('navigation.featured_photography_title'),
                    'blurb' => $t('navigation.featured_photography_blurb'),
                    'href' => $url('photography/galleries'),
                ],
                'items' => [
                    ['label' => $t('navigation.overview'), 'sub' => $t('navigation.sub_photo_overview'), 'href' => $url('photography')],
                    ['label' => $t('navigation.gallery'), 'sub' => $t('navigation.sub_galleries'), 'href' => $url('photography/galleries')],
                    ['label' => $t('navigation.behind_the_scenes'), 'sub' => $t('navigation.sub_bts'), 'href' => $url('photography/behind-the-scenes')],
                    ['label' => $t('navigation.services'), 'sub' => $t('navigation.sub_photo_services'), 'href' => $url('photography/services')],
                    ['label' => $t('navigation.photo_quote'), 'sub' => $t('navigation.sub_photo_quote'), 'href' => $url('photography/quote')],
                ],
            ],
            [
                'key' => 'explore',
                'dot' => 'explore',
                'href' => $url('explore'),
                'label' => $t('navigation.explore'),
                'tagline' => $t('navigation.tagline_explore'),
                'featured' => [
                    'title' => $t('navigation.featured_explore_title'),
                    'blurb' => $t('navigation.featured_explore_blurb'),
                    'href' => $url('explore/locations'),
                ],
                'items' => [
                    ['label' => $t('navigation.overview'), 'sub' => $t('navigation.sub_explore_overview'), 'href' => $url('explore')],
                    ['label' => $t('navigation.portfolio'), 'sub' => $t('navigation.sub_portfolio'), 'href' => $url('explore/portfolio')],
                    ['label' => $t('navigation.locations'), 'sub' => $t('navigation.sub_locations'), 'href' => $url('explore/locations')],
                    ['label' => $t('navigation.gear'), 'sub' => $t('navigation.sub_gear'), 'href' => $url('explore/gear')],
                    ['label' => $t('navigation.services'), 'sub' => $t('navigation.sub_services'), 'href' => $url('explore/services')],
                    ['label' => $t('navigation.articles'), 'sub' => $t('navigation.sub_articles'), 'href' => $url('explore/articles')],
                ],
            ],
        ];

        // Flat destination list for the ⌘K command palette (grouped by world).
        $pages = [['label' => $t('navigation.home'), 'href' => $this->urls->route('home', [], $locale), 'world' => 'neutral']];
        foreach ($worlds as $w) {
            foreach ($w['items'] as $it) {
                $pages[] = ['label' => $w['label'] . ' · ' . $it['label'], 'href' => $it['href'], 'world' => $w['key']];
            }
        }
        foreach (['clients', 'about', 'blog', 'contact', 'colophon', 'legal', 'status'] as $k) {
            $pages[] = ['label' => $t('navigation.' . $k), 'href' => $url($k), 'world' => 'general'];
        }

        $labels = [
            'featured' => $t('navigation.mega_featured'),
            'open' => $t('navigation.mega_open'),
            'paletteLabel' => $t('navigation.palette_label'),
            'placeholder' => $t('navigation.palette_placeholder'),
            'empty' => $t('navigation.palette_empty'),
        ];

        return ['worlds' => $worlds, 'pages' => $pages, 'labels' => $labels];
    }

    /**
     * @param array{worlds: list<array<string, mixed>>, pages: list<array<string, string>>, labels: array<string, string>} $nav
     */
    public function json(array $nav): string
    {
        // Embedded raw in a <script> data island: JSON_HEX_TAG keeps a "</script>" in a label from closing it.
        return json_encode($nav, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_THROW_ON_ERROR);
    }

    /**
     * Section-bar links for neutral / general pages. The header renders each
     * label through @t, so 'label' is a translation key.
     *
     * @return list<array{label: string, href: string}>
     */
    public function generalLinks(string $locale): array
    {
        $url = fn (string $key): string => $this->urls->route($key, [], $locale);

        return [
            ['label' => 'navigation.about', 'href' => $url('about')],
            ['label' => 'navigation.blog', 'href' => $url('blog')],
            ['label' => 'navigation.contact', 'href' => $url('contact')],
        ];
    }
}
