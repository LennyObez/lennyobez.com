<?php

declare(strict_types=1);

namespace App\Support;

/**
 * Client-delivery registry: curated records kept as code, each pointing at a generated manifest that is
 * the single source of truth for the frames' facts. The licence lets the client publish the frames on
 * social media if the photographer is credited and the image is not altered; anything else needs consent.
 */
final readonly class Deliveries
{
    /** @var array<string, array<string, mixed>> */
    public const array ALL = [
        'dl-2025-001' => [
            'ref' => 'DL-2025-001',
            'client' => 'Oli Skeal Tattoo',
            'clientSlug' => 'oli-skeal-tattoo',
            'delivered' => '2025-06-21',
            'year' => 2025,
            // Shown in the meta strip; localized via photography.dlv_shoot_value_*.
            'shootKey' => 'reportage_portrait',
            'manifest' => 'oli-skeal-tattoo',
            'dir' => '/assets/images/deliveries/oli-skeal-tattoo',
            // 1-based frames for the client page: card thumbnail and cover banner.
            'coverFrame' => 13,
            'ficheCoverFrame' => 12,
            'lead' => [
                'fr' => "Les images de l’événement tattoo du 21 juin 2025 au studio Inkvictus : les artistes à leurs stands, les dermographes en action et le studio, livrées en résolution web avec la licence qui les accompagne.",
                'en' => 'The frames from the 21 June 2025 tattoo event at the Inkvictus studio: the artists at their stands, tattoo machines at work and the studio itself, delivered at web resolution with the licence that travels with them.',
                'nl' => 'De beelden van het tattoo-evenement van 21 juni 2025 in studio Inkvictus: de artiesten aan hun stands, tatoeëermachines in actie en de studio zelf, geleverd op webresolutie met de licentie die erbij hoort.',
                'de' => 'Die Bilder des Tattoo-Events vom 21. Juni 2025 im Studio Inkvictus: die Künstler an ihren Ständen, Tätowiermaschinen bei der Arbeit und das Studio selbst, geliefert in Webauflösung mit der zugehörigen Lizenz.',
            ],
            // Dedicated meta of at most 155 chars, since the lead is too long for a snippet; it
            // keeps the licence mention, which identifies the delivered works.
            'metaDescription' => [
                'fr' => "Les images de l’événement tattoo du 21 juin 2025 au studio Inkvictus, livrées en résolution web avec la licence qui les accompagne.",
                'en' => 'Photos from the 21 June 2025 tattoo event at the Inkvictus studio, delivered at web resolution with the licence that travels with them.',
                'nl' => 'De beelden van het tattoo-evenement van 21 juni 2025 in studio Inkvictus, geleverd op webresolutie met de licentie die erbij hoort.',
                'de' => 'Die Bilder des Tattoo-Events vom 21. Juni 2025 im Studio Inkvictus, geliefert in Webauflösung mit der zugehörigen Lizenz.',
            ],
        ],
    ];

    /** @return ?array<string, mixed> */
    public static function find(string $slug): ?array
    {
        return self::ALL[strtolower($slug)] ?? null;
    }

    /**
     * Deliveries made for a given client page, keyed by delivery slug.
     *
     * @return array<string, array<string, mixed>>
     */
    public static function byClient(string $clientSlug): array
    {
        return array_filter(self::ALL, static fn (array $d): bool => $d['clientSlug'] === $clientSlug);
    }

    /**
     * The frames manifest (facts read from the originals by the pipeline).
     *
     * @param array<string, mixed> $delivery
     *
     * @return list<array<string, mixed>>
     */
    public static function frames(array $delivery): array
    {
        $manifest = $delivery['manifest'] ?? null;
        if (!is_string($manifest)) {
            return [];
        }
        $file = dirname(__DIR__, 2) . '/resources/import/images/deliveries/' . $manifest . '.php';
        $frames = is_file($file) ? require $file : [];
        // The manifest is generated code: a malformed one fails loudly rather than rendering partial frames.
        if (!is_array($frames)) {
            throw new \UnexpectedValueException('Delivery manifest ' . $file . ' must return an array of frames.');
        }

        $list = [];
        foreach ($frames as $frame) {
            if (!is_array($frame)) {
                throw new \UnexpectedValueException('Delivery manifest ' . $file . ' holds a frame that is not an array.');
            }
            $row = [];
            foreach ($frame as $key => $value) {
                if (!is_string($key)) {
                    throw new \UnexpectedValueException('Delivery manifest ' . $file . ' holds a frame with a non-string key.');
                }
                $row[$key] = $value;
            }
            $list[] = $row;
        }

        return $list;
    }

    /**
     * Human caption for a frame, derived from the curated filename when the
     * file carries no IPTC caption: known series prefixes become their brand
     * label, trailing descriptors are cleaned up, bare numbering is dropped.
     *
     * @param array<string, mixed> $frame
     */
    public static function caption(array $frame): string
    {
        if (!empty($frame['caption'])) {
            if (!is_string($frame['caption'])) {
                throw new \UnexpectedValueException('A delivery frame caption must be a string.');
            }

            return $frame['caption'];
        }

        $series = [
            'inkvictus-tattoo-studio' => 'Inkvictus Tattoo Studio',
            'oli-skeal-tattoo-olivier-tirtiat' => 'Oli Skeal Tattoo · Olivier Tirtiat',
            'oli-skeal-tattoo' => 'Oli Skeal Tattoo',
            'scratchatouille-tattoo-bastien-pierre' => 'Scratchatouille Tattoo · Bastien Pierre',
            'scratchatouille-tattoo' => 'Scratchatouille Tattoo',
            'sophie-art-tattoo-sophie-gemine' => 'Sophie Art Tattoo · Sophie Gemine',
            'spookyso-tattoo-sophie-guiot' => 'SpookySo Tattoo · Sophie Guiot',
            'spookyso-tattoo' => 'SpookySo Tattoo',
        ];
        $descriptors = [
            'vue-aerienne-cote' => 'vue aérienne, côté',
            'vue-aerienne' => 'vue aérienne',
            'carte-visite' => 'carte de visite',
            'dermographe-en-action-macro' => 'dermographe en action, macro',
            'dermographe-en-action' => 'dermographe en action',
            'dermatographe-en-action-macro' => 'dermographe en action, macro',
            'dermatographe-en-action' => 'dermographe en action',
            'dermographe-aiguille-au-repos' => 'dermographe, aiguille au repos',
            'dermographe-aiguille-en-action' => 'dermographe, aiguille en action',
            'stand-macro' => 'stand, macro',
            'stand' => 'stand',
            'before' => 'avant l’événement',
            'realisation' => 'réalisation',
            'portrait-macro' => 'macro',
            'angle-1' => '',
            'angle-2' => '',
            'paysage' => '',
            'portrait' => '',
            'macro' => 'macro',
        ];

        $file = $frame['file'] ?? null;
        if (!is_string($file)) {
            throw new \UnexpectedValueException('A delivery frame must name its file.');
        }
        $label = $file;
        $rest = '';
        foreach ($series as $prefix => $name) {
            if (str_starts_with($file, $prefix)) {
                $label = $name;
                $rest = trim(substr($file, strlen($prefix)), '-');
                break;
            }
        }
        // Drop bare numbering, keep the descriptive tail.
        $rest = trim((string) preg_replace('/^\d+-?/', '', $rest), '-');
        $desc = $descriptors[$rest] ?? ($rest !== '' && !ctype_digit($rest) ? str_replace('-', ' ', $rest) : '');

        return $desc !== '' ? $label . ' · ' . $desc : $label;
    }
}
