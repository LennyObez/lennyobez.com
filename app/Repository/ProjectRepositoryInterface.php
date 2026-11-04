<?php

declare(strict_types=1);

namespace App\Repository;

use App\Domain\Project;

/**
 * Read access to development portfolio projects. Every method resolves
 * translations for the requested locale and falls back to English.
 */
interface ProjectRepositoryInterface
{
    /**
     * Published projects, ordered by sort then id.
     *
     * @return list<Project>
     */
    public function all(string $locale): array;

    /**
     * Published featured projects only, ordered by sort then id.
     *
     * @return list<Project>
     */
    public function featured(string $locale): array;

    /**
     * Published projects of a world (projects.world), ordered by sort then id.
     *
     * @return list<Project>
     */
    public function byWorld(string $world, string $locale): array;

    /**
     * Published projects carried out for a single client (by client slug),
     * ordered by sort then id.
     *
     * @return list<Project>
     */
    public function byClient(string $clientSlug, string $locale): array;

    /**
     * A single published project by slug, with its technologies and
     * screenshots eager-loaded. Null when not found.
     */
    public function find(string $slug, string $locale): ?Project;
}
