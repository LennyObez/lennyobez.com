<?php

declare(strict_types=1);

namespace App\Domain;

/**
 * One newsletter subscription row. `confirmedAt` NULL = pending double opt-in:
 * the address exists in the table but is NOT active and must never be mailed
 * anything except its own confirmation link.
 */
final readonly class NewsletterSubscriber
{
    public function __construct(
        public string $email,
        public string $locale,
        public string $token,
        public ?string $confirmedAt,
    ) {}
}
