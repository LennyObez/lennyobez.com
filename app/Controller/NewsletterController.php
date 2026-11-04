<?php

declare(strict_types=1);

namespace App\Controller;

use App\Repository\NewsletterRepositoryInterface;
use App\Security\TimeTrap;
use App\Support\Contact;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Log\LoggerInterface;
use Pulsar\Config\I18nConfig;
use App\Security\FormRateLimiter;
use Pulsar\Http\Validation\Rule\Email;
use Pulsar\Http\Validation\Rule\MaxLength;
use Pulsar\Http\Validation\Rule\Required;
use Pulsar\Http\Validation\Validator;
use Pulsar\I18n\Locale\LocalizedUrlGenerator;
use Pulsar\I18n\TranslatorInterface;
use Pulsar\Mail\Address;
use Pulsar\Mail\MailManagerInterface;
use Pulsar\Mail\Message;
use Pulsar\Security\Csrf\CsrfTokenManagerInterface;
use Pulsar\View\Engine\TemplateEngineInterface;
use Throwable;

use function bin2hex;
use function hash;
use function in_array;
use function is_string;
use function mb_strtolower;
use function preg_match;
use function random_bytes;
use function sprintf;
use function trim;

/**
 * Newsletter with GDPR double opt-in: a subscribe stores a pending row and mails only a confirm link until
 * it is clicked; unsubscribe deletes the row. Same protection stack as ContactController, and a
 * bot-invented address never confirms, so the opt-in itself is the final gate.
 */
final readonly class NewsletterController extends PageController
{
    /** Confirm/unsubscribe capability: 32 random bytes, hex-encoded. */
    private const string TOKEN_PATTERN = '/^[a-f0-9]{64}$/';

    /** Built inline: the validator is stateless and the framework does not bind it in the container. */
    private Validator $validator;

    public function __construct(
        TemplateEngineInterface $view,
        LocalizedUrlGenerator $urls,
        TranslatorInterface $translator,
        I18nConfig $i18n,
        private CsrfTokenManagerInterface $csrf,
        private MailManagerInterface $mail,
        private TimeTrap $timeTrap,
        private FormRateLimiter $rateLimiter,
        private NewsletterRepositoryInterface $subscribers,
        private LoggerInterface $logger,
    ) {
        parent::__construct($view, $urls, $translator, $i18n);
        $this->validator = new Validator();
    }

    /**
     * Log a rejected subscribe, silent-accept gates included: a caught reader never gets a confirm link,
     * so this line is the only way to notice and reach back out. The IP serves bot-flood correlation;
     * it is personal data, so it goes only to the application log, rotated and deleted by production.
     *
     * @param array<string, mixed> $data
     */
    private function logReject(ServerRequestInterface $request, string $reason, array $data): void
    {
        $get = static fn(string $k): string => is_string($data[$k] ?? null) ? trim($data[$k]) : '';

        $this->logger->warning('Newsletter subscribe rejected: ' . $reason, [
            'form' => 'newsletter',
            'reason' => $reason,
            'locale' => $this->locale($request),
            'path' => $request->getUri()->getPath(),
            'ip' => $request->getServerParams()['REMOTE_ADDR'] ?? '',
            'email' => $get('email'),
        ]);
    }

    public function subscribe(ServerRequestInterface $request): ResponseInterface
    {
        $this->applyRenderLocale($this->locale($request));

        $data = self::formBody($request);
        $value = static fn(string $k): string => is_string($data[$k] ?? null) ? trim($data[$k]) : '';
        $email = $value('email');

        // CSRF is checked here, not by CsrfMiddleware, so a stale token re-renders the form with
        // the email intact and a localized message (same pattern as ContactController).
        $csrf = is_string($data['_csrf_token'] ?? null) ? $data['_csrf_token'] : $request->getHeaderLine('X-CSRF-Token');
        if (!$this->csrf->validate($csrf)) {
            $this->logReject($request, 'csrf', $data);

            return $this->formPage($request, $email, $this->translator->translate('errors.csrf_form'), 403);
        }

        $ip = $request->getServerParams()['REMOTE_ADDR'] ?? '';
        $ipHash = hash('sha256', is_string($ip) ? $ip : '');
        if ($this->rateLimiter->hit('newsletter.' . $ipHash)->exceeded()) {
            $this->logReject($request, 'rate_limit', $data);

            return $this->formPage($request, $email, $this->translator->translate('newsletter.error_rate'), 429);
        }

        // Honeypot: show the normal success page so a bot cannot tell, store nothing. The log
        // line is the only trace if a real browser ever autofills the trap.
        if ($value('ref_code') !== '') {
            $this->logReject($request, 'honeypot', $data);

            return $this->statusPage($request, 'newsletter.subscribe', [], 'subscribed', 200);
        }

        // Time-trap: a near-instant submit is automated; silent accept as well.
        if (!$this->timeTrap->passes($value(TimeTrap::FIELD))) {
            $this->logReject($request, 'time_trap', $data);

            return $this->statusPage($request, 'newsletter.subscribe', [], 'subscribed', 200);
        }

        $result = $this->validator->validate($data, [
            'email' => [new Required(), new Email(), new MaxLength(255)],
        ]);
        if ($result->failed()) {
            return $this->formPage($request, $email, $this->translator->translate('newsletter.error_email'), 422);
        }

        $locale = $this->locale($request);
        $email = mb_strtolower($email);
        $resend = false;

        try {
            $existing = $this->subscribers->findByEmail($email);

            if ($existing !== null && $existing->confirmedAt !== null) {
                return $this->statusPage($request, 'newsletter.subscribe', [], 'already', 200);
            }

            // A pending row resends its same token. The insert ignores a concurrent duplicate,
            // and the re-read picks up whichever token actually landed.
            $resend = $existing !== null;
            if ($existing === null) {
                $this->subscribers->add($email, $locale, bin2hex(random_bytes(32)));
                $existing = $this->subscribers->findByEmail($email);
            }
            $token = $existing->token ?? '';

            if ($token !== '') {
                $this->sendConfirmation($request, $email, $token, $locale);
            }
        } catch (Throwable $e) {
            // Database or mail unavailable: a localized error beats a 500. The exception is
            // logged because this cause lives outside the code and is otherwise unattributable.
            $this->logger->error('Newsletter subscribe failed: infrastructure', [
                'form' => 'newsletter',
                'locale' => $locale,
                'email' => $email,
                'exception' => $e,
            ]);

            return $this->formPage($request, $email, $this->translator->translate('newsletter.error_generic'), 503);
        }

        // Success trace: separates "confirm mail never sent" from "sent, never clicked", and
        // records when the re-read returned no token although the page says "subscribed".
        $this->logger->info($token !== '' ? 'Newsletter confirmation sent' : 'Newsletter subscribe stored without token', [
            'form' => 'newsletter',
            'locale' => $locale,
            'email' => $email,
            'resend' => $resend,
        ]);

        return $this->statusPage($request, 'newsletter.subscribe', [], 'subscribed', 200);
    }

    public function confirm(ServerRequestInterface $request, string $token = ''): ResponseInterface
    {
        $key = 'newsletter.confirm';

        if (preg_match(self::TOKEN_PATTERN, $token) !== 1) {
            return $this->statusPage($request, $key, ['token' => $token], 'invalid', 404);
        }

        try {
            $confirmed = $this->subscribers->confirm($token);
        } catch (Throwable) {
            $confirmed = false;
        }

        return $confirmed
            ? $this->statusPage($request, $key, ['token' => $token], 'confirmed', 200)
            : $this->statusPage($request, $key, ['token' => $token], 'invalid', 404);
    }

    public function unsubscribe(ServerRequestInterface $request, string $token = ''): ResponseInterface
    {
        $key = 'newsletter.unsubscribe';

        if (preg_match(self::TOKEN_PATTERN, $token) !== 1) {
            return $this->statusPage($request, $key, ['token' => $token], 'invalid', 404);
        }

        try {
            $removed = $this->subscribers->remove($token);
        } catch (Throwable) {
            $removed = false;
        }

        return $removed
            ? $this->statusPage($request, $key, ['token' => $token], 'unsubscribed', 200)
            : $this->statusPage($request, $key, ['token' => $token], 'invalid', 404);
    }

    /**
     * The plain-text double opt-in email. The confirm URL is duplicated into metadata because the log
     * transport used in development records metadata, not bodies.
     */
    private function sendConfirmation(ServerRequestInterface $request, string $email, string $token, string $locale): void
    {
        $base = $this->baseUrl($request);
        $confirmUrl = $base . $this->urls->route('newsletter.confirm', ['token' => $token], $locale);
        $unsubscribeUrl = $base . $this->urls->route('newsletter.unsubscribe', ['token' => $token], $locale);

        $this->mail->raw(new Message(
            from: new Address(Contact::EMAIL, 'Lenny Obez'),
            to: [new Address(self::headerSafe($email))],
            subject: $this->translator->translate('newsletter.mail_subject'),
            replyTo: new Address(Contact::EMAIL, 'Lenny Obez'),
            textBody: sprintf(
                "%s\n\n%s\n\n%s\n\n--\n%s\n%s",
                $this->translator->translate('newsletter.mail_intro'),
                $confirmUrl,
                $this->translator->translate('newsletter.mail_ignore'),
                $this->translator->translate('newsletter.mail_unsubscribe_note'),
                $unsubscribeUrl,
            ),
            metadata: ['form' => 'newsletter-confirm', 'locale' => $locale, 'confirm_url' => $confirmUrl],
        ));
    }

    /**
     * Failed submit: re-render the form with the email intact, fresh tokens and the localized error,
     * so a retry is one click.
     */
    private function formPage(ServerRequestInterface $request, string $oldEmail, string $error, int $status): ResponseInterface
    {
        return $this->render($request, 'newsletter.subscribe', [], 'error', $status, $error, $oldEmail);
    }

    /**
     * Message-only outcome (subscribed / already / confirmed / unsubscribed / invalid).
     *
     * @param array<string, string> $params
     */
    private function statusPage(ServerRequestInterface $request, string $routeKey, array $params, string $state, int $status): ResponseInterface
    {
        return $this->render($request, $routeKey, $params, $state, $status);
    }

    /**
     * Render the shared newsletter status page. $state picks the localized
     * title/message pair; 'error' additionally re-shows the subscribe form.
     *
     * @param array<string, string> $params
     */
    private function render(
        ServerRequestInterface $request,
        string $routeKey,
        array $params,
        string $state,
        int $status,
        string $error = '',
        string $oldEmail = '',
    ): ResponseInterface {
        $locale = $this->locale($request);
        $showForm = $state === 'error';
        $ok = in_array($state, ['subscribed', 'confirmed', 'unsubscribed'], true);

        $data = $this->pageData($request, $routeKey, [
            'section' => 'neutral',
            'pageTitle' => $this->translator->translate('newsletter.' . $state . '_title'),
            'titleContext' => 'navigation.blog',
            'metaDescription' => $this->translator->translate('newsletter.meta_description'),
            'metaRobots' => 'noindex, follow',
            'ogType' => 'website',
            'confirmOk' => $ok,
            'confirmTitle' => $this->translator->translate('newsletter.' . $state . '_title'),
            'confirmMessage' => $showForm ? '' : $this->translator->translate('newsletter.' . $state . '_message'),
            'nlShowForm' => $showForm,
            'nlError' => $error,
            'nlOldEmail' => $oldEmail,
            'backHref' => $this->urls->route('blog', [], $locale),
            'sectionBar' => [
                'world' => 'navigation.blog',
                'tagline' => 'sectionbar.blog',
                'links' => $this->generalSectionLinks($locale),
            ],
        ], params: $params);

        return $this->html($this->view->render('theme.newsletter.status', $data), $status);
    }
}
