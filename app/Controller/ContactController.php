<?php

declare(strict_types=1);

namespace App\Controller;

use App\Security\FormSpamVerdict;
use App\Security\TimeTrap;
use Psr\Http\Message\ResponseInterface;
use Psr\Log\LoggerInterface;
use App\Security\FormRateLimiter;
use Psr\Http\Message\ServerRequestInterface;
use Pulsar\Config\I18nConfig;
use Pulsar\Http\Validation\Rule\Email;
use Pulsar\Http\Validation\Rule\In;
use Pulsar\Http\Validation\Rule\MaxLength;
use Pulsar\Http\Validation\Rule\MinLength;
use Pulsar\Http\Validation\Rule\Required;
use Pulsar\Http\Validation\Validator;
use Pulsar\I18n\Locale\LocalizedUrlGenerator;
use Pulsar\I18n\TranslatorInterface;
use App\Support\Contact;
use Pulsar\Mail\Address;
use Pulsar\Mail\MailManagerInterface;
use Pulsar\Mail\Message;
use Pulsar\Security\AntiSpam\AntiSpamContext;
use Pulsar\Security\AntiSpam\AntiSpamPipelineInterface;
use Pulsar\Security\Csrf\CsrfTokenManagerInterface;
use Pulsar\View\Engine\TemplateEngineInterface;

use function hash;
use function in_array;
use function is_string;
use function sprintf;
use function time;
use function trim;

/**
 * Contact form. Hard gates (honeypot, time-trap, managed challenge when a token was sent) reject; content
 * scorers only flag for review, so a real lead is never dropped for its prose. A missing challenge token
 * means a no-JS client, covered by CSRF, honeypot and rate limit (config/anti-spam.php).
 */
final readonly class ContactController extends PageController
{
    /** Visible intents offered by the select; constrains the submitted value. */
    private const array INTENTS = ['dev', 'migration', 'photo', 'explore', 'other'];

    /** Built inline: the validator is stateless and the framework does not bind it in the container. */
    private Validator $validator;

    public function __construct(
        TemplateEngineInterface $view,
        LocalizedUrlGenerator $urls,
        TranslatorInterface $translator,
        I18nConfig $i18n,
        private CsrfTokenManagerInterface $csrf,
        private AntiSpamPipelineInterface $antiSpam,
        private MailManagerInterface $mail,
        private TimeTrap $timeTrap,
        private FormRateLimiter $rateLimiter,
        private LoggerInterface $logger,
    ) {
        parent::__construct($view, $urls, $translator, $i18n);
        $this->validator = new Validator();
    }

    /**
     * Log a rejected submission, silent-accept gates included: the identity fields let a real visitor
     * caught by a gate be noticed and contacted. The IP serves bot-flood correlation; it is personal
     * data, so it goes only to the application log, rotated and deleted by production.
     *
     * @param array<string, mixed> $data
     */
    private function logReject(ServerRequestInterface $request, string $reason, array $data): void
    {
        $get = static fn(string $k): string => is_string($data[$k] ?? null) ? trim($data[$k]) : '';

        $this->logger->warning('Contact form rejected: ' . $reason, [
            'form' => 'contact',
            'reason' => $reason,
            'locale' => $this->locale($request),
            'path' => $request->getUri()->getPath(),
            'ip' => $request->getServerParams()['REMOTE_ADDR'] ?? '',
            'name' => $get('name'),
            'email' => $get('email'),
            'subject' => $get('subject'),
        ]);
    }

    public function show(ServerRequestInterface $request): ResponseInterface
    {
        // Deep-link preselection (?sujet=migration): only a value from the closed INTENTS
        // list survives, so the raw parameter never reaches the view.
        $sujet = $request->getQueryParams()['sujet'] ?? null;
        $old = is_string($sujet) && in_array($sujet, self::INTENTS, true) ? ['intent' => $sujet] : [];

        return $this->render($request, $old, [], 200);
    }

    public function submit(ServerRequestInterface $request): ResponseInterface
    {
        $data = self::formBody($request);
        $value = static fn(string $k): string => is_string($data[$k] ?? null) ? trim($data[$k]) : '';

        // CSRF is checked here, not by CsrfMiddleware, so a stale token re-renders the form with
        // the input intact and a localized message instead of a bare 403 page. The synchronizer
        // token is the full check; the 403 makes contact.js fall back to a native submit.
        $csrf = is_string($data['_csrf_token'] ?? null) ? $data['_csrf_token'] : $request->getHeaderLine('X-CSRF-Token');
        if (!$this->csrf->validate($csrf)) {
            $this->logReject($request, 'csrf', $data);

            return $this->render($request, $data, ['errors' => ['form' => $this->translator->translate('errors.csrf_form')]], 403);
        }

        // Rate limit per IP per form, counting every post. On exceed, give feedback:
        // a human can wait or send an email directly.
        $ip = $request->getServerParams()['REMOTE_ADDR'] ?? '';
        $ipHash = hash('sha256', is_string($ip) ? $ip : '');
        if ($this->rateLimiter->hit('contact.' . $ipHash)->exceeded()) {
            $this->logReject($request, 'rate_limit', $data);

            return $this->render($request, $data, ['errors' => ['form' => $this->translator->translate('contact.error_rate')]], 429);
        }

        // Honeypot: show success so a bot cannot tell it was rejected, but send nothing. The log
        // line is the only trace if a real browser ever autofills the trap.
        if ($value('ref_code') !== '') {
            $this->logReject($request, 'honeypot', $data);

            return $this->render($request, [], ['sent' => true], 200);
        }

        // Time-trap: a near-instant submit is automated; silent accept, like the honeypot.
        if (!$this->timeTrap->passes($value(TimeTrap::FIELD))) {
            $this->logReject($request, 'time_trap', $data);

            return $this->render($request, [], ['sent' => true], 200);
        }

        $result = $this->validator->validate($data, [
            'name' => [new Required(), new MaxLength(120)],
            'email' => [new Required(), new Email(), new MaxLength(255)],
            'intent' => [new In(self::INTENTS)],
            'subject' => [new Required(), new MaxLength(160)],
            'message' => [new Required(), new MinLength(20), new MaxLength(5000)],
        ]);

        if ($result->failed()) {
            // Top-of-form summary + the per-field messages, so the visitor cannot miss
            // that something needs fixing even if the failing field is below the fold.
            $errors = ['form' => $this->translator->translate('contact.error_validation')];
            foreach ($result->violations as $v) {
                $errors[$v->field] ??= $this->translator->translate('contact.error_' . $v->field);
            }

            return $this->render($request, $data, ['errors' => $errors], 422);
        }

        // The e-mail-domain check is a hard gate on every path, JS or not, which closes the
        // no-JS route the body-only checks leave open. The captcha is hard only when a token
        // was sent (an invalid token means tampering or replay).
        $captcha = $value(FormSpamVerdict::CAPTCHA_FIELD);
        $context = new AntiSpamContext(
            body: $value('message'),
            ipHash: $ipHash,
            formFields: $data,
            captchaToken: $captcha !== '' ? $captcha : null,
            submissionTimestamp: time(),
            email: $value('email'),
        );

        $verdict = FormSpamVerdict::from($this->antiSpam->evaluate($context), $captcha !== '');
        if ($verdict->hardFailed) {
            // The e-mail-domain gate gets an address-specific message so a typo is actionable.
            // An expired challenge token lands in the generic branch, so the log records whether
            // a token was present: "JS never ran" versus "token went stale while writing".
            $isEmailDomain = $verdict->hardCheck === 'email_domain';
            $this->logReject(
                $request,
                $isEmailDomain ? 'email_domain' : ($captcha === '' ? 'spam_no_captcha_token' : 'spam_captcha_invalid'),
                $data,
            );

            $messageKey = $isEmailDomain ? 'contact.error_email_domain' : 'contact.error_spam';
            $errors = ['form' => $this->translator->translate($messageKey)];
            if ($isEmailDomain) {
                $errors['email'] = $this->translator->translate($messageKey);
            }

            return $this->render($request, $data, ['errors' => $errors], 422);
        }

        // A high content score is delivered anyway, flagged "[?]" for review.
        $flagged = $verdict->flagged();
        $intentLabel = $this->translator->translate('contact.intent_' . ($value('intent') ?: 'other'));
        // From and To are the same per-world, per-locale address, so each enquiry lands in its
        // world's inbox. Reply-To carries the visitor so replies reach them directly.
        $worldAddress = Contact::fromAddress($value('intent') ?: 'other', $this->locale($request));

        // The internal notification view is French only; the visitor acknowledgement renders
        // in the submission locale.
        $locale = $this->locale($request);
        $name = $value('name');
        $firstName = strtok($name, ' ') ?: $name;
        $submittedAt = new \DateTimeImmutable('now', new \DateTimeZone('Europe/Brussels'))->format('d/m/Y · H:i');
        $replyMailto = 'mailto:' . $value('email') . '?subject=' . rawurlencode('Re: ' . $value('subject'));

        $internalHtml = $this->view->render('emails.internal', [
            'tagLabel' => 'Contact', 'tagBg' => '#F1F5F9', 'tagBorder' => '#E2E8F0', 'tagColor' => '#475569',
            'submittedAt' => $submittedAt, 'name' => $name, 'email' => $value('email'),
            'phone' => null, 'phoneHref' => null,
            'fields' => [
                ['label' => 'Objet', 'value' => $value('subject')],
                ['label' => 'Intention', 'value' => $intentLabel],
                ['label' => 'Message', 'value' => $value('message')],
            ],
            'lines' => null, 'net' => null, 'vat' => null, 'gross' => null,
            'firstName' => $firstName, 'replyMailto' => $replyMailto, 'source' => '/contact',
        ]);

        $this->mail->raw(new Message(
            from: new Address($worldAddress, 'lennyobez.com'),
            to: [new Address($worldAddress, 'Lenny Obez')],
            subject: ($flagged ? '[?] ' : '') . '[Contact] ' . self::headerSafe($value('subject')),
            replyTo: new Address(self::headerSafe($value('email')), self::headerSafe($value('name'))),
            htmlBody: $internalHtml,
            textBody: sprintf(
                "Name: %s\nEmail: %s\nIntent: %s\n\n%s",
                $value('name'),
                $value('email'),
                $intentLabel,
                $value('message'),
            ),
            metadata: ['form' => 'contact', 'locale' => $this->locale($request), 'spam_score' => (string) $verdict->contentScore],
        ));

        // Acknowledgement only when not spam-flagged, to avoid backscatter to a spoofed address.
        // Reply-To is the site address so any reply reaches the main inbox.
        if (!$flagged) {
            $ackHtml = $this->view->render('emails.contact-ack', [
                'firstName' => $firstName, 'name' => $name,
                'subject' => $value('subject'), 'message' => $value('message'),
                'logoUrl' => $this->baseUrl($request) . '/assets/email/monogram-combined.png',
                'homeUrl' => $this->baseUrl($request) . $this->urls->route('home', [], $locale),
            ]);
            $this->mail->raw(new Message(
                from: new Address($worldAddress, 'Lenny Obez'),
                to: [new Address(self::headerSafe($value('email')), self::headerSafe($value('name')))],
                subject: $this->translator->translate('contact.ack_subject'),
                replyTo: new Address(Contact::EMAIL, 'Lenny Obez'),
                htmlBody: $ackHtml,
                textBody: sprintf(
                    "%s\n\n--\n%s: %s\n%s: %s\n%s: %s\n%s: %s\n\n%s\n--\n\n%s",
                    $this->translator->translate('contact.ack_intro'),
                    $this->translator->translate('contact.label_name'), $value('name'),
                    $this->translator->translate('contact.label_email'), $value('email'),
                    $this->translator->translate('contact.label_intent'), $intentLabel,
                    $this->translator->translate('contact.label_subject'), $value('subject'),
                    $value('message'),
                    $this->translator->translate('contact.ack_outro'),
                ),
                metadata: ['form' => 'contact-ack', 'locale' => $this->locale($request)],
            ));
        }

        // Success trace: tells an enquiry that never reached the inbox apart from one the site
        // never accepted (an unset MAIL_DRIVER logs mail instead of sending it).
        $this->logger->info('Contact form sent', [
            'form' => 'contact',
            'locale' => $locale,
            'intent' => $value('intent') ?: 'other',
            'email' => $value('email'),
            'flagged' => $flagged,
            'spam_score' => $verdict->contentScore,
        ]);

        return $this->render($request, [], ['sent' => true], 200);
    }

    /**
     * Render the contact page. $old re-populates fields after a failed submit;
     * $state carries 'errors' (field => message) and/or 'sent' (bool).
     *
     * @param array<string, mixed> $old
     * @param array{errors?: array<string, string>, sent?: bool} $state
     */
    private function render(ServerRequestInterface $request, array $old, array $state, int $status): ResponseInterface
    {
        $oldValue = static fn(string $k): string => is_string($old[$k] ?? null) ? $old[$k] : '';

        $data = $this->pageData($request, 'contact', [
            'section' => 'neutral',
            'metaTitle' => $this->translator->translate('seo.title_contact'),
            'metaDescription' => $this->translator->translate('seo.contact'),
            'ogType' => 'website',
            'scripts' => ['/assets/contact.min.js'],
            'csrfToken' => $this->csrf->getToken(),
            'timeTrapToken' => $this->timeTrap->issue(),
            'errors' => $state['errors'] ?? [],
            'sent' => $state['sent'] ?? false,
            'intents' => self::INTENTS,
            'old' => [
                'name' => $oldValue('name'),
                'email' => $oldValue('email'),
                'subject' => $oldValue('subject'),
                'message' => $oldValue('message'),
                'intent' => in_array($oldValue('intent'), self::INTENTS, true) ? $oldValue('intent') : 'dev',
            ],
            'sectionBar' => [
                'world' => 'navigation.contact',
                'tagline' => 'sectionbar.contact',
                'links' => $this->generalSectionLinks($this->locale($request)),
            ],
        ], breadcrumbKey: 'navigation.contact', pageNode: [
            '@type' => 'ContactPage',
            'name' => $this->translator->translate('seo.h1_contact'),
            'mainEntity' => ['@id' => $this->baseUrl($request) . '/#lenny'],
        ]);

        return $this->html($this->view->render('theme.contact', $data), $status);
    }

}
