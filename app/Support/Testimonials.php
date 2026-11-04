<?php

declare(strict_types=1);

namespace App\Support;

use Pulsar\I18n\TranslatorInterface;

use function array_map;
use function array_slice;

/**
 * Client testimonials: quote texts live in the `testimonials` catalog, author, role and photo here.
 * Deliberately no Review or aggregateRating markup: an organization's reviews of itself are ineligible
 * for review stars and risk a structured-data spam action, so the quotes stay unmarked visible text.
 */
final class Testimonials
{
    /** @var list<array{id: string, author: string, role: string, photo: ?string}> Display order. */
    private const array LIST = [
        ['id' => 't_gallez', 'author' => 'Alain Gallez', 'role' => 'Cofondateur, Stereopsia', 'photo' => 'alain-gallez'],
        ['id' => 't_grignard', 'author' => 'Benjamin Grignard', 'role' => 'Digital Account Consultant, eTeamsys', 'photo' => 'benjamin-grignard'],
        ['id' => 't_lefebvre', 'author' => 'Virginie Lefebvre', 'role' => 'Commerciale, Sparring Partner Management', 'photo' => 'virginie-lefebvre'],
        ['id' => 't_rousselle', 'author' => 'Jean-Claude Rousselle', 'role' => 'Indépendant, JCR-BioEnergy', 'photo' => 'jean-claude-rousselle'],
        ['id' => 't_didot', 'author' => 'Dwight Didot', 'role' => 'Stagiaire, YnnovaSport.be', 'photo' => 'dwight-didot'],
        ['id' => 't_tricot', 'author' => 'Valérie Tricot', 'role' => 'Gérante & responsable RH, Sparring Partner Management', 'photo' => 'valerie-tricot'],
        ['id' => 't_gooris', 'author' => 'Florentin Gooris', 'role' => 'Fondateur, La THArée Bière', 'photo' => 'florentin-gooris'],
        ['id' => 't_libert', 'author' => 'Julien Libert', 'role' => 'Chargé de projet Produits Nature, Visit Wallonia', 'photo' => 'julien-libert'],
        ['id' => 't_vandeneede', 'author' => 'Marie-Claire Van Den Eede', 'role' => 'POM SUPPORT', 'photo' => 'marie-claire-van-den-eede'],
        ['id' => 't_morleghem', 'author' => 'Pierre Morleghem', 'role' => 'Cofondateur & vidéaste, IMAGO', 'photo' => 'pierre-morleghem'],
        ['id' => 't_guiot', 'author' => 'Sophie Guiot', 'role' => 'Indépendante, site web et photo', 'photo' => 'sophie-guiot'],
        ['id' => 't_sawalda', 'author' => 'Dylanna Sawalda', 'role' => 'Modèle', 'photo' => 'dylanna-sawalda'],
        ['id' => 't_schmitz', 'author' => 'Andrea Schmitz', 'role' => 'Cliente photographie', 'photo' => 'andrea-schmitz'],
        ['id' => 't_deghislage', 'author' => 'Maria Deghislage', 'role' => 'Cliente photographie', 'photo' => 'maria-deghislage'],
        ['id' => 't_wilmet', 'author' => 'Marvin Wilmet', 'role' => 'Client', 'photo' => 'marvin-wilmet'],
        ['id' => 't_pascolo', 'author' => 'Raphaël Pascolo', 'role' => 'Client, séance famille', 'photo' => 'raphael-pascolo'],
        ['id' => 't_andries', 'author' => 'Carol-ann Andries', 'role' => 'Cliente photographie', 'photo' => null],
        ['id' => 't_colpin', 'author' => 'Benjamin Colpin', 'role' => 'Initiation photographie', 'photo' => null],
        ['id' => 't_pierre', 'author' => 'Marlène Pierre', 'role' => 'Cliente photographie', 'photo' => null],
        ['id' => 't_samson', 'author' => 'Antoine Samson', 'role' => 'Client photo, exploration et web', 'photo' => 'antoine-samson'],
        ['id' => 't_rossoux', 'author' => 'Sébastien Rossoux', 'role' => 'Client photographie', 'photo' => null],
        ['id' => 't_vanransbeeck', 'author' => 'Marc Van Ransbeeck', 'role' => 'Client', 'photo' => null],
    ];

    /**
     * Client page slug => testimonial ids, so a client page quotes its own client. Only authors whose
     * organization has a client page are mapped.
     *
     * @var array<string, list<string>>
     */
    private const array CLIENT_SLUGS = [
        'jcr-bioenergy' => ['t_rousselle'],
        'spookyso' => ['t_guiot'],
        'stereopsia' => ['t_gallez'],
        'eteamsys' => ['t_grignard'],
        'biere-la-tharee' => ['t_gooris'],
        'van-den-eede' => ['t_vandeneede'],
        'ynnovasports' => ['t_didot'],
    ];

    /**
     * The localized testimonials of a client page (empty when none).
     *
     * @return list<array{text: string, author: string, role: string}>
     */
    public static function forClient(TranslatorInterface $translator, string $slug): array
    {
        $ids = self::CLIENT_SLUGS[$slug] ?? [];
        if ($ids === []) {
            return [];
        }

        $byId = [];
        foreach (self::LIST as $t) {
            $byId[$t['id']] = $t;
        }

        $out = [];
        foreach ($ids as $id) {
            if (!isset($byId[$id])) {
                continue;
            }
            $out[] = [
                'text' => $translator->translate('testimonials.' . $id),
                'author' => $byId[$id]['author'],
                'role' => $byId[$id]['role'],
            ];
        }

        return $out;
    }

    /**
     * Localized visible items. `photo` is null when no headshot exists; the view
     * then renders an initials avatar from `initials`.
     *
     * @return list<array{text: string, author: string, role: string, photo: ?string, initials: string}>
     */
    public static function items(TranslatorInterface $translator, ?int $limit = null): array
    {
        $list = $limit !== null ? array_slice(self::LIST, 0, $limit) : self::LIST;

        return array_map(
            static fn (array $t): array => [
                'text' => $translator->translate('testimonials.' . $t['id']),
                'author' => $t['author'],
                'role' => $t['role'],
                'photo' => $t['photo'] !== null ? '/assets/images/testimonials/' . $t['photo'] . '.jpg' : null,
                'initials' => self::initials($t['author']),
            ],
            $list,
        );
    }

    /** First letter of the first and last name part, uppercased (avatar fallback). */
    private static function initials(string $name): string
    {
        $parts = preg_split('/\s+/', trim($name)) ?: [];
        $first = $parts[0] ?? '';
        $last = $parts[count($parts) - 1] ?? '';

        return mb_strtoupper(mb_substr($first, 0, 1) . mb_substr($last, 0, 1));
    }
}
