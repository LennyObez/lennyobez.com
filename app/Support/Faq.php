<?php

declare(strict_types=1);

namespace App\Support;

use Pulsar\I18n\TranslatorInterface;

use function array_keys;
use function array_map;
use function json_encode;

/**
 * FAQ per world: the texts live in the `faq` catalog as `<id>_q` / `<id>_a`, this class owns their order
 * and emits the FAQPage JSON-LD (HEX-escaped). The visible answers are what earns snippets; the JSON-LD
 * is a cheap bonus, since the FAQ rich result is restricted to government and health sites.
 */
final class Faq
{
    /** @var array<string, list<string>> Ordered question ids per world. */
    private const array IDS = [
        'dev' => [
            'dev_cost', 'dev_migration', 'dev_audit', 'dev_inherited', 'dev_regie', 'dev_vet', 'dev_security',
            'dev_fullstack', 'dev_remote', 'dev_mentor', 'dev_php', 'dev_quoting', 'dev_audit_time',
        ],
        'photo' => [
            'photo_cost', 'photo_location', 'photo_genres', 'photo_turnaround', 'photo_teams',
            'photo_included', 'photo_rights', 'photo_travel', 'photo_backup', 'photo_evaluate',
        ],
        'explore' => [
            'explore_scout', 'explore_skills', 'explore_fulltime', 'explore_cost', 'explore_safety',
            'explore_insurance', 'explore_ardenne', 'explore_process', 'explore_reach',
        ],
        // National pillar page (development/web-developer-belgium).
        'belgium' => [
            'be_cost', 'be_time', 'be_small', 'be_cms', 'be_takeover', 'be_where', 'be_contact',
        ],
    ];

    /**
     * Localized visible items for a world, in order.
     *
     * @return list<array{q: string, a: string}>
     */
    public static function items(TranslatorInterface $translator, string $world): array
    {
        return array_map(
            static fn (string $id): array => [
                'q' => $translator->translate('faq.' . $id . '_q'),
                'a' => $translator->translate('faq.' . $id . '_a'),
            ],
            self::IDS[$world] ?? [],
        );
    }

    /**
     * schema.org FAQPage JSON-LD <script> for a world, or '' if the world is unknown.
     */
    public static function jsonLd(TranslatorInterface $translator, string $world): string
    {
        $items = self::items($translator, $world);
        if ($items === []) {
            return '';
        }

        $mainEntity = array_map(
            static fn (array $item): array => [
                '@type' => 'Question',
                'name' => $item['q'],
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $item['a']],
            ],
            $items,
        );

        $json = json_encode(
            ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $mainEntity],
            JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_THROW_ON_ERROR,
        );

        return '<script type="application/ld+json">' . $json . '</script>';
    }

    /**
     * Combined FAQPage JSON-LD for the standalone /faq page (all three worlds).
     */
    public static function allJsonLd(TranslatorInterface $translator): string
    {
        $mainEntity = [];
        foreach (array_keys(self::IDS) as $world) {
            foreach (self::items($translator, $world) as $item) {
                $mainEntity[] = [
                    '@type' => 'Question',
                    'name' => $item['q'],
                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => $item['a']],
                ];
            }
        }

        $json = json_encode(
            ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $mainEntity],
            JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_THROW_ON_ERROR,
        );

        return '<script type="application/ld+json">' . $json . '</script>';
    }
}
