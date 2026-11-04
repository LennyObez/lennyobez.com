<?php

declare(strict_types=1);

namespace App\Controller;

use App\Repository\AppointmentRepositoryInterface;
use App\Security\FormSpamVerdict;
use App\Security\TimeTrap;
use Psr\Http\Message\ResponseInterface;
use Psr\Log\LoggerInterface;
use App\Security\FormRateLimiter;
use Psr\Http\Message\ServerRequestInterface;
use Pulsar\Config\I18nConfig;
use Pulsar\Http\Validation\Rule\Email;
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
use function is_string;
use function sprintf;
use function time;
use function trim;

/**
 * Photography quote: a client-side estimator plus an enquiry form carrying the figure the visitor saw.
 * A valid POST both stores an appointment row and emails the enquiry, so the enquiry survives a mail
 * delivery failure.
 */
final readonly class PhotoBookingController extends PageController
{
    /**
     * Base "from" price per shoot type (EUR excl. VAT): the template's data-price attributes and the
     * JSON-LD offers both render from this array.
     */
    private const array SHOOT = [
        'idphoto' => 25,
        'portrait' => 200,
        'corporate' => 600,
        'event' => 600,
        'auto' => 700,
        'packshot' => 200,
        'realestate' => 300,
        'other' => 500,
    ];

    /** Per extra person on an identity-photo session (EUR excl. VAT): a quantity, like the travel
     *  distance, rather than a flat option. */
    public const int ID_PHOTO_PER_PERSON = 10;

    private Validator $validator;

    public function __construct(
        TemplateEngineInterface $view,
        LocalizedUrlGenerator $urls,
        TranslatorInterface $translator,
        I18nConfig $i18n,
        private CsrfTokenManagerInterface $csrf,
        private AntiSpamPipelineInterface $antiSpam,
        private MailManagerInterface $mail,
        private AppointmentRepositoryInterface $appointments,
        private TimeTrap $timeTrap,
        private FormRateLimiter $rateLimiter,
        private LoggerInterface $logger,
    ) {
        parent::__construct($view, $urls, $translator, $i18n);
        $this->validator = new Validator();
    }

    /**
     * Log a rejected enquiry, silent-accept gates included: a caught visitor can be contacted before the
     * shoot date passes. The IP serves bot-flood correlation; it is personal data, so it goes only to the
     * application log, which production rotates and deletes on a fixed schedule (outside this repository).
     *
     * @param array<string, mixed> $data
     */
    private function logReject(ServerRequestInterface $request, string $reason, array $data): void
    {
        $get = static fn(string $k): string => is_string($data[$k] ?? null) ? trim($data[$k]) : '';

        $this->logger->warning('Photo booking rejected: ' . $reason, [
            'form' => 'photo-quote',
            'reason' => $reason,
            'locale' => $this->locale($request),
            'path' => $request->getUri()->getPath(),
            'ip' => $request->getServerParams()['REMOTE_ADDR'] ?? '',
            'name' => $get('name'),
            'email' => $get('email'),
            'type' => $get('estimate_type') !== '' ? $get('estimate_type') : $get('type'),
            'date' => $get('date'),
        ]);
    }

    public function quote(ServerRequestInterface $request): ResponseInterface
    {
        return $this->renderQuote($request, false, [], [], 200);
    }

    public function quoteSubmit(ServerRequestInterface $request): ResponseInterface
    {
        $data = self::formBody($request);
        $str = static fn(string $k): string => is_string($data[$k] ?? null) ? trim($data[$k]) : '';

        // CSRF is checked here, not by CsrfMiddleware, so a stale token re-renders the form with a
        // localized message (see ContactController::submit).
        $csrf = is_string($data['_csrf_token'] ?? null) ? $data['_csrf_token'] : $request->getHeaderLine('X-CSRF-Token');
        if (!$this->csrf->validate($csrf)) {
            $this->logReject($request, 'csrf', $data);

            return $this->renderQuote($request, false, ['form' => $this->translator->translate('errors.csrf_form')], $data, 403);
        }

        $ip = $request->getServerParams()['REMOTE_ADDR'] ?? '';
        $ipHash = hash('sha256', is_string($ip) ? $ip : '');
        if ($this->rateLimiter->hit('photo-quote.' . $ipHash)->exceeded()) {
            $this->logReject($request, 'rate_limit', $data);

            return $this->renderQuote($request, false, ['form' => $this->translator->translate('booking.error_rate')], $data, 429);
        }

        // Honeypot and time-trap accept silently; the log line is the only trace if a real
        // browser ever autofills the trap.
        if ($str('ref_code') !== '') {
            $this->logReject($request, 'honeypot', $data);

            return $this->renderQuote($request, true, [], [], 200);
        }

        if (!$this->timeTrap->passes($str(TimeTrap::FIELD))) {
            $this->logReject($request, 'time_trap', $data);

            return $this->renderQuote($request, true, [], [], 200);
        }

        $result = $this->validator->validate($data, [
            'name' => [new Required(), new MaxLength(120)],
            'email' => [new Required(), new Email(), new MaxLength(255)],
            'brief' => [new Required(), new MinLength(15), new MaxLength(4000)],
        ]);

        if ($result->failed()) {
            $errors = [];
            foreach ($result->violations as $v) {
                $errors[$v->field] ??= $this->translator->translate('booking.error_' . $v->field);
            }

            return $this->renderQuote($request, false, $errors, $data, 422);
        }

        // Content scorers only flag; the captcha is a hard gate only when a token was sent
        // (see FormSpamVerdict).
        $captcha = $str(FormSpamVerdict::CAPTCHA_FIELD);
        $context = new AntiSpamContext(
            body: $str('brief'),
            ipHash: $ipHash,
            formFields: $data,
            captchaToken: $captcha !== '' ? $captcha : null,
            submissionTimestamp: time(),
        );
        $verdict = FormSpamVerdict::from($this->antiSpam->evaluate($context), $captcha !== '');
        if ($verdict->hardFailed) {
            // The only gate that shows an error, and where an expired challenge token lands: logging
            // whether a token was present tells "JS never ran" from "token went stale".
            $this->logReject($request, $captcha === '' ? 'spam_no_captcha_token' : 'spam_captcha_invalid', $data);

            return $this->renderQuote($request, false, ['form' => $this->translator->translate('booking.error_spam')], $data, 422);
        }

        // The estimator posts ASCII keys and integers only, whitelisted here and expanded server-side
        // into a localized recap. Keys rather than a delimited summary keep the POST body clear of
        // web application firewall command-injection heuristics.
        $validOpt = ['hour', 'shooter', 'studio', 'drone', 'rush'];
        $validUsage = ['personal', 'commercial', 'packaging'];
        $validSched = ['standard', 'weekend', 'express'];
        $typeKey = isset(self::SHOOT[$str('estimate_type')]) ? $str('estimate_type') : '';
        $estOptions = array_values(array_filter(
            array_map('trim', explode(',', $str('estimate_options'))),
            static fn (string $o): bool => in_array($o, $validOpt, true),
        ));
        $estUsage = in_array($str('estimate_usage'), $validUsage, true) ? $str('estimate_usage') : '';
        $estSchedule = in_array($str('estimate_schedule'), $validSched, true) ? $str('estimate_schedule') : '';
        $estTravelKm = max(0, min(2000, (int) $str('estimate_travel')));
        // Extra people apply to identity photos only, even if a crafted POST sends them elsewhere.
        $estPersons = $typeKey === 'idphoto' ? max(0, min(20, (int) $str('estimate_persons'))) : 0;

        // The internal notification is French only; the acknowledgement uses the submission locale.
        // The estimate is the figure the visitor saw, clamped.
        $locale = $this->locale($request);
        $fmt = static fn (int $n): string => number_format($n, 2, ',', '.') . ' €';
        $netAmount = max(0, min(1000000, (int) $str('estimate_net')));
        $grossAmount = max(0, min(1000000, (int) $str('estimate_gross')));
        $hasEstimate = $grossAmount > 0;
        $netText = $hasEstimate ? $fmt($netAmount) : '—';
        $vatText = $hasEstimate ? $fmt($grossAmount - $netAmount) : '—';
        $grossText = $hasEstimate ? $fmt($grossAmount) : '—';
        $firstName = strtok($str('name'), ' ') ?: $str('name');
        $submittedAt = new \DateTimeImmutable('now', new \DateTimeZone('Europe/Brussels'))->format('d/m/Y · H:i');

        // A no-JS submission has no estimator key, so the select text stands in.
        $shootLabel = function (string $loc) use ($typeKey, $str): string {
            return $typeKey !== ''
                ? $this->translator->translate('photoquote.type_' . $typeKey, [], $loc)
                : ($str('type') !== '' ? $str('type') : '—');
        };
        $recapRows = function (string $loc) use ($estOptions, $estUsage, $estSchedule, $estTravelKm, $estPersons): array {
            $t = fn (string $k): string => $this->translator->translate($k, [], $loc);
            $rows = [];
            if ($estOptions !== []) {
                $labels = array_map(fn (string $o): string => $t('photoquote.opt_' . $o), $estOptions);
                $rows[] = ['label' => $t('photoquote.step_options'), 'value' => implode(', ', $labels)];
            }
            if ($estUsage !== '') {
                $rows[] = ['label' => $t('photoquote.step_usage'), 'value' => $t('photoquote.usage_' . $estUsage)];
            }
            if ($estSchedule !== '') {
                $rows[] = ['label' => $t('photoquote.step_schedule'), 'value' => $t('photoquote.sched_' . $estSchedule)];
            }
            if ($estPersons > 0) {
                $rows[] = ['label' => $t('photoquote.persons_label'), 'value' => (string) $estPersons];
            }
            if ($estTravelKm > 0) {
                $rows[] = ['label' => $t('quote.travel_label'), 'value' => $estTravelKm . ' km'];
            }
            return $rows;
        };

        // French plain-text recap for storage and the internal notification.
        $estimateText = '';
        if ($hasEstimate) {
            $parts = ['Type: ' . $shootLabel('fr')];
            foreach ($recapRows('fr') as $row) {
                $parts[] = $row['label'] . ': ' . $row['value'];
            }
            $parts[] = 'HTVA: ' . $netText . ' / TVAC: ' . $grossText;
            $estimateText = implode("\n", $parts);
        }
        $briefStored = $estimateText !== ''
            ? $str('brief') . "\n\n--- Estimation ---\n" . $estimateText
            : $str('brief');

        $this->appointments->create(
            name: $str('name'),
            email: $str('email'),
            type: $typeKey !== '' ? $typeKey : ($str('type') !== '' ? $str('type') : null),
            preferredDate: $str('date') !== '' ? $str('date') : null,
            location: $str('location') !== '' ? $str('location') : null,
            brief: $briefStored,
            locale: $locale,
            ipHash: $ipHash,
        );

        // From and To are the same per-locale photography address, so enquiries land in that inbox.
        $photoAddress = Contact::fromAddress('photography', $locale);
        $body = sprintf(
            "Name: %s\nEmail: %s\nShoot type: %s\nPreferred date: %s\nLocation: %s\n\n%s\n\nEstimate:\n%s",
            $str('name'),
            $str('email'),
            $shootLabel('fr'),
            $str('date') !== '' ? $str('date') : 'not specified',
            $str('location') !== '' ? $str('location') : 'not specified',
            $str('brief'),
            $estimateText !== '' ? $estimateText : 'not computed',
        );

        $internalHtml = $this->view->render('emails.internal', [
            'tagLabel' => 'Devis photo', 'tagBg' => '#FDF3E3', 'tagBorder' => '#F3DEB0', 'tagColor' => '#B45309',
            'submittedAt' => $submittedAt, 'name' => $str('name'), 'email' => $str('email'), 'phone' => null, 'phoneHref' => null,
            'fields' => array_merge(
                [['label' => 'Type de séance', 'value' => $shootLabel('fr')]],
                $recapRows('fr'),
                array_values(array_filter([
                    $str('date') !== '' ? ['label' => 'Date souhaitée', 'value' => $str('date')] : null,
                    $str('location') !== '' ? ['label' => 'Lieu', 'value' => $str('location')] : null,
                    ['label' => 'Brief', 'value' => $str('brief')],
                ])),
            ),
            'lines' => $hasEstimate ? [['label' => $shootLabel('fr'), 'amount' => $netText]] : null,
            'net' => $netText, 'vat' => $vatText, 'gross' => $grossText,
            'firstName' => $firstName,
            'replyMailto' => 'mailto:' . $str('email') . '?subject=' . rawurlencode('Re: ' . $shootLabel('fr')),
            'source' => '/photographie/devis',
        ]);

        $this->mail->raw(new Message(
            from: new Address($photoAddress, 'lennyobez.com'),
            to: [new Address($photoAddress, 'Lenny Obez')],
            subject: ($verdict->flagged() ? '[?] ' : '') . '[Photo] ' . self::headerSafe($shootLabel('fr')) . ' / ' . self::headerSafe($str('name')),
            replyTo: new Address(self::headerSafe($str('email')), self::headerSafe($str('name'))),
            htmlBody: $internalHtml,
            textBody: $body,
            metadata: ['form' => 'photo-quote', 'locale' => $this->locale($request), 'spam_score' => (string) $verdict->contentScore],
        ));

        // Acknowledgement only when not spam-flagged, to avoid backscatter.
        if (!$verdict->flagged()) {
            $ackHtml = $this->view->render('emails.quote-photo', [
                'firstName' => $firstName,
                'shootType' => $shootLabel($locale),
                'recap' => $recapRows($locale),
                'date' => $str('date') !== '' ? $str('date') : '—',
                'location' => $str('location') !== '' ? $str('location') : '—',
                'brief' => $str('brief'),
                'hasEstimate' => $hasEstimate,
                'net' => $netText, 'vat' => $vatText, 'gross' => $grossText,
                'logoUrl' => $this->baseUrl($request) . '/assets/email/monogram-photo.png',
                'homeUrl' => $this->baseUrl($request) . $this->urls->route('home', [], $locale),
            ]);
            $this->mail->raw(new Message(
                from: new Address($photoAddress, 'Lenny Obez'),
                to: [new Address(self::headerSafe($str('email')), self::headerSafe($str('name')))],
                subject: $this->translator->translate('contact.ack_subject'),
                replyTo: new Address(Contact::EMAIL, 'Lenny Obez'),
                htmlBody: $ackHtml,
                textBody: $this->translator->translate('contact.ack_intro') . "\n\n--\n" . $body . "\n--\n\n" . $this->translator->translate('contact.ack_outro'),
                metadata: ['form' => 'photo-quote-ack', 'locale' => $this->locale($request)],
            ));
        }

        // Success trace: tells an enquiry that never reached the inbox apart from one the site never
        // accepted (an unset MAIL_DRIVER logs mail instead of sending it).
        $this->logger->info('Photo booking sent', [
            'form' => 'photo-quote',
            'locale' => $locale,
            'type' => $typeKey !== '' ? $typeKey : ($str('type') ?: 'unspecified'),
            'email' => $str('email'),
            'gross' => $grossAmount,
            'flagged' => $verdict->flagged(),
            'spam_score' => $verdict->contentScore,
        ]);

        return $this->renderQuote($request, true, [], [], 200);
    }

    /**
     * @param array<string, string> $errors
     * @param array<string, mixed> $old
     */
    private function renderQuote(ServerRequestInterface $request, bool $sent, array $errors, array $old, int $status): ResponseInterface
    {
        $oldValue = static fn(string $k): string => is_string($old[$k] ?? null) ? $old[$k] : '';

        $data = $this->pageData($request, 'photography/quote', [
            'section' => 'photography',
            'metaTitle' => $this->translator->translate('seo.title_photo_quote'),
            'metaDescription' => $this->translator->translate('seo.photo_quote'),
            'ogType' => 'website',
            'ogImage' => '/assets/og/photography.png',
            'styles' => ['/assets/calendar.min.css'],
            'scripts' => ['/assets/quote.min.js', '/assets/calendar.min.js', '/assets/contact.min.js', '/assets/spectilt.min.js'],
            'csrfToken' => $this->csrf->getToken(),
            'timeTrapToken' => $this->timeTrap->issue(),
            'sent' => $sent,
            'errors' => $errors,
            'shootPrices' => self::SHOOT,
            'old' => [
                'name' => $oldValue('name'),
                'email' => $oldValue('email'),
                'type' => $oldValue('type'),
                'date' => $oldValue('date'),
                'location' => $oldValue('location'),
                'brief' => $oldValue('brief'),
            ],
            'sectionBar' => ['world' => 'navigation.photography', 'tagline' => 'sectionbar.quote_calculator', 'links' => $this->worldSectionLinks('photography', $this->locale($request))],
        ], breadcrumbKey: 'navigation.photo_quote', pageNode: [
            // Service, not a bare WebPage, so the page carries machine-readable pricing.
            '@type' => 'Service',
            'name' => $this->translator->translate('photoquote.service_name'),
            'serviceType' => 'Photography',
            'provider' => ['@id' => $this->baseUrl($request) . '/#org'],
            'about' => ['@id' => $this->baseUrl($request) . '/#lenny'],
            'hasOfferCatalog' => $this->offerCatalog(),
        ]);

        return $this->html($this->view->render('theme.photography.quote', $data), $status);
    }

    /**
     * One Offer per shoot type from the SHOOT constant the estimator also renders. Prices exclude VAT,
     * hence valueAddedTaxIncluded: false.
     *
     * @return array<string, mixed>
     */
    private function offerCatalog(): array
    {
        $offers = [];
        foreach (self::SHOOT as $type => $price) {
            $offers[] = [
                '@type' => 'Offer',
                'name' => $this->translator->translate('photoquote.type_' . $type),
                'description' => $this->translator->translate('photoquote.type_' . $type . '_note'),
                'priceSpecification' => [
                    '@type' => 'PriceSpecification',
                    'price' => $price,
                    'priceCurrency' => 'EUR',
                    'valueAddedTaxIncluded' => false,
                ],
            ];
        }

        return [
            '@type' => 'OfferCatalog',
            'name' => $this->translator->translate('photoquote.step_type'),
            'itemListElement' => $offers,
        ];
    }
}
