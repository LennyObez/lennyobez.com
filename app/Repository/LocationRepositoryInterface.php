<?php

declare(strict_types=1);

namespace App\Repository;

use App\Domain\Location;

/**
 * Read access to explore locations. Name, description and image alt resolve
 * for the requested locale, falling back to English.
 */
interface LocationRepositoryInterface
{
    /**
     * Published locations, ordered by sort then id.
     *
     * @return list<Location>
     */
    public function all(string $locale): array;
}
