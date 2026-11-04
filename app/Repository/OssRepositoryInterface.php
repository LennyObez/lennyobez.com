<?php

declare(strict_types=1);

namespace App\Repository;

use App\Domain\OssContribution;
use App\Domain\OssProject;

/**
 * Read access to own open-source projects and contributions to other
 * projects. Descriptions resolve for the requested locale, falling back to
 * English.
 */
interface OssRepositoryInterface
{
    /**
     * Published own open-source projects, ordered by sort then id.
     *
     * @return list<OssProject>
     */
    public function ownProjects(string $locale): array;

    /**
     * Published contributions to other projects, ordered by sort then id.
     *
     * @return list<OssContribution>
     */
    public function contributions(string $locale): array;
}
