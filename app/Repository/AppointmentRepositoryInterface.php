<?php

declare(strict_types=1);

namespace App\Repository;

/**
 * Write access for photography booking enquiries. There is no read side and no
 * DTO: the booking controller persists a single row alongside the enquiry
 * email.
 */
interface AppointmentRepositoryInterface
{
    /**
     * Persist a new booking enquiry. `created_at` is set server-side (NOW());
     * `status` defaults to 'new'. `$ipHash` is a hashed client IP for
     * anti-abuse, or null when unavailable.
     */
    public function create(
        string $name,
        string $email,
        ?string $type,
        ?string $preferredDate,
        ?string $location,
        string $brief,
        string $locale,
        ?string $ipHash,
    ): void;
}
