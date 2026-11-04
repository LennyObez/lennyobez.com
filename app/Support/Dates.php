<?php

declare(strict_types=1);

namespace App\Support;

/**
 * Localized display of ISO dates. A constant table rather than the i18n catalog (which cannot resolve
 * arrays) or IntlDateFormatter (an extra extension whose output depends on the host's locale data): it
 * is cheaper and identical on every host.
 */
final readonly class Dates
{
    /** @var array<string, list<string>> Month names indexed 0 = January. */
    private const array MONTHS = [
        'fr' => ['janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre'],
        'en' => ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'],
        'nl' => ['januari', 'februari', 'maart', 'april', 'mei', 'juni', 'juli', 'augustus', 'september', 'oktober', 'november', 'december'],
        'de' => ['Januar', 'Februar', 'März', 'April', 'Mai', 'Juni', 'Juli', 'August', 'September', 'Oktober', 'November', 'Dezember'],
    ];

    /**
     * Day, month name and year in the locale's order: French writes the first of the month as an
     * ordinal and German adds the ordinal dot. A non-ISO input or unknown locale is returned unchanged.
     */
    public static function label(?string $isoDate, string $locale): ?string
    {
        if ($isoDate === null) {
            return null;
        }

        if (!isset(self::MONTHS[$locale]) || preg_match('/^(\d{4})-(\d{2})-(\d{2})/', $isoDate, $m) !== 1) {
            return $isoDate;
        }

        $year = $m[1];
        $month = (int) $m[2];
        $day = (int) $m[3];

        if ($month < 1 || $month > 12) {
            return $isoDate;
        }

        $monthName = self::MONTHS[$locale][$month - 1];

        return match ($locale) {
            'fr' => ($day === 1 ? '1er' : (string) $day) . ' ' . $monthName . ' ' . $year,
            'de' => $day . '. ' . $monthName . ' ' . $year,
            default => $day . ' ' . $monthName . ' ' . $year,
        };
    }
}
