<?php

declare(strict_types=1);

namespace App\Repository\Pg;

use App\Repository\AppointmentRepositoryInterface;
use Pulsar\Database\ConnectionManagerInterface;

/**
 * PostgreSQL implementation of {@see AppointmentRepositoryInterface}: write-only. `created_at` comes from
 * NOW() and `status` from its column default, so neither is written here.
 */
final readonly class PgAppointmentRepository implements AppointmentRepositoryInterface
{
    use PositionalBindings;

    public function __construct(
        private ConnectionManagerInterface $connections,
    ) {}

    public function create(
        string $name,
        string $email,
        ?string $type,
        ?string $preferredDate,
        ?string $location,
        string $brief,
        string $locale,
        ?string $ipHash,
    ): void {

        $this->run(
            <<<'SQL'
            INSERT INTO appointments
                (name, email, type, preferred_date, location, brief, locale, ip_hash, created_at)
            VALUES
                (?, ?, ?, ?, ?, ?, ?, ?, NOW())
            SQL,
            [$name, $email, $type, $preferredDate, $location, $brief, $locale, $ipHash],
        );
    }
}
