<?php

declare(strict_types=1);

namespace App\Domain;

/**
 * A single key/value fact on a project case study (e.g. value "4,500",
 * label "Daily peak"). The value is literal; the label is locale-resolved.
 *
 * @see \App\Repository\ProjectRepositoryInterface
 */
final readonly class ProjectFact
{
    public function __construct(
        public string $value,
        public string $label,
    ) {}
}
