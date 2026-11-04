<?php

declare(strict_types=1);

namespace App\Support;

use DateTimeImmutable;
use DateTimeZone;

/**
 * Figures that age on their own: hard-coded, they would silently turn false on a birthday or a new year.
 */
final class Experience
{
    /** The first professional engagement that can be cited officially. */
    private const string CAREER_START = '2014-12-01';

    private const string BIRTH_DATE = '1996-07-22';

    /** Full years of professional experience since CAREER_START. */
    public static function years(): int
    {
        return self::fullYearsSince(self::CAREER_START);
    }

    public static function age(): int
    {
        return self::fullYearsSince(self::BIRTH_DATE);
    }

    private static function fullYearsSince(string $date): int
    {
        $tz = new DateTimeZone('Europe/Brussels');

        return (new DateTimeImmutable($date, $tz))
            ->diff(new DateTimeImmutable('now', $tz))
            ->y;
    }
}
