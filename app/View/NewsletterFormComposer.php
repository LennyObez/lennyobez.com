<?php

declare(strict_types=1);

namespace App\View;

use App\Security\TimeTrap;
use Pulsar\Security\Csrf\CsrfTokenManagerInterface;
use Pulsar\View\Engine\ViewContext;
use Throwable;

/**
 * View composer supplying the newsletter form's CSRF and time-trap tokens to every page embedding it. On
 * a session-less route getToken() throws, so the token degrades to empty: the form still renders and a
 * submit shows the localized expired-token message instead of a 500. Registered in routes/web.php.
 */
final readonly class NewsletterFormComposer
{
    public function __construct(
        private CsrfTokenManagerInterface $csrf,
        private ?TimeTrap $timeTrap,
    ) {}

    /**
     * @return array{nlCsrfToken: string, nlTimeTrapToken: string}
     */
    public function __invoke(ViewContext $context): array
    {
        try {
            $csrfToken = $this->csrf->getToken();
        } catch (Throwable) {
            $csrfToken = '';
        }

        return [
            'nlCsrfToken' => $csrfToken,
            'nlTimeTrapToken' => $this->timeTrap?->issue() ?? '',
        ];
    }
}
