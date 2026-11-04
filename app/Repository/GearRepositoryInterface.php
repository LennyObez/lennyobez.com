<?php

declare(strict_types=1);

namespace App\Repository;

use App\Domain\GearItem;

/**
 * Read access to gear items for the /explore/gear sections.
 */
interface GearRepositoryInterface
{
    /**
     * Published gear items for one category, localized with fallback to `en`,
     * ordered by sort then id.
     *
     * @param string $category One of: camera|vehicle|safety|tech.
     * @return list<GearItem> Empty list when the category has no published items.
     */
    public function byCategory(string $category, string $locale): array;
}
