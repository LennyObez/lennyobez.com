<?php

declare(strict_types=1);

namespace App\Repository;

use App\Domain\NewsletterSubscriber;

/**
 * Newsletter subscription storage (double opt-in). Confirm and remove are
 * keyed by the emailed token only, so the public confirm/unsubscribe URLs
 * never expose or accept an email address.
 */
interface NewsletterRepositoryInterface
{
    public function findByEmail(string $email): ?NewsletterSubscriber;

    /** Insert a pending (unconfirmed) subscription. No-op if the email exists. */
    public function add(string $email, string $locale, string $token): void;

    /** Mark the token's row confirmed (idempotent). True when the token exists. */
    public function confirm(string $token): bool;

    /** Delete the token's row entirely. True when a row was removed. */
    public function remove(string $token): bool;
}
