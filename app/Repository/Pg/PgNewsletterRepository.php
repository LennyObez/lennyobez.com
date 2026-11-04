<?php

declare(strict_types=1);

namespace App\Repository\Pg;

use App\Domain\NewsletterSubscriber;
use App\Repository\NewsletterRepositoryInterface;
use Pulsar\Database\ConnectionManagerInterface;

/**
 * PostgreSQL implementation of {@see NewsletterRepositoryInterface}. The insert ignores a duplicate email,
 * so a double submit can never 500 on the unique constraint; confirm keeps the original date through
 * COALESCE, so a second click is idempotent and still succeeds.
 */
final readonly class PgNewsletterRepository implements NewsletterRepositoryInterface
{
    use PositionalBindings;

    public function __construct(
        private ConnectionManagerInterface $connections,
    ) {}

    public function findByEmail(string $email): ?NewsletterSubscriber
    {
        $result = $this->select(
            'SELECT email, locale, token, confirmed_at FROM newsletter_subscribers WHERE email = ?',
            [$email],
        );

        foreach ($result->rows as $row) {
            // NOT NULL text columns; confirmed_at is the only nullable one.
            return new NewsletterSubscriber(
                email: $row->getString('email'),
                locale: $row->getString('locale'),
                token: $row->getString('token'),
                confirmedAt: $row->getNullableString('confirmed_at'),
            );
        }

        return null;
    }

    public function add(string $email, string $locale, string $token): void
    {
        $this->run(
            <<<'SQL'
            INSERT INTO newsletter_subscribers (email, locale, token, created_at)
            VALUES (?, ?, ?, NOW())
            ON CONFLICT (email) DO NOTHING
            SQL,
            [$email, $locale, $token],
        );
    }

    public function confirm(string $token): bool
    {
        return $this->run(
            'UPDATE newsletter_subscribers SET confirmed_at = COALESCE(confirmed_at, NOW()) WHERE token = ?',
            [$token],
        ) > 0;
    }

    public function remove(string $token): bool
    {
        return $this->run(
            'DELETE FROM newsletter_subscribers WHERE token = ?',
            [$token],
        ) > 0;
    }
}
