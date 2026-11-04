<?php

declare(strict_types=1);

namespace App\Repository;

use App\Domain\Client;

/**
 * Read access to the client roster. The sector label resolves for
 * the requested locale, falling back to English.
 */
interface ClientRepositoryInterface
{
    /**
     * Published clients, ordered by sort then id.
     *
     * @return list<Client>
     */
    public function all(string $locale): array;

    /**
     * Published clients for a given world, ordered by sort then id.
     *
     * @return list<Client>
     */
    public function byWorld(string $world, string $locale): array;

    /**
     * Featured clients for a given world (for the world's landing page roster).
     *
     * @return list<Client>
     */
    public function featured(string $world, string $locale): array;

    /**
     * A single published client by slug, hydrated for its client page (enterprise
     * number, intermediary and engagement included), or null if not found.
     */
    public function find(string $slug, string $locale): ?Client;
}
