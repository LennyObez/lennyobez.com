<?php

declare(strict_types=1);

namespace App\Controller;

use App\Repository\ArticleRepositoryInterface;
use App\Security\FormSpamVerdict;
use App\Security\TimeTrap;
use Psr\Http\Message\ResponseInterface;
use Psr\Log\LoggerInterface;
use Pulsar\Http\RateLimit\RateLimiterInterface;
use Psr\Http\Message\ServerRequestInterface;
use Pulsar\Config\I18nConfig;
use Pulsar\Http\Validation\Rule\Email;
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

use function array_intersect_key;
use function array_sum;
use function hash;
use function implode;
use function is_array;
use function is_string;
use function max;
use function min;
use function number_format;
use function time;
use function trim;

/**
 * Development quote calculator: an indicative estimate, no payment. The browser shows a running figure,
 * but on submit the total is recomputed server-side from the same price table, never trusted from the
 * client, and emailed.
 */
final readonly class QuoteController extends PageController
{
    /** Project base price (EUR excl. VAT); the form's data-price attributes mirror these. */
    private const array TYPE = [
        'audit_light' => 490,
        'audit_standard' => 1500,
        'audit_full' => 2000,
        'vitrine' => 1500,
        'corporate' => 5000,
        'ecommerce' => 6500,
        'app' => 15000,
    ];

    /** Scope add-ons (EUR excl. VAT). `pay` is waived with an e-commerce base, `cms` with a corporate one;
     *  SEO is included in every project, so it is not an add-on. */
    private const array SCOPE = ['cms' => 2500, 'pay' => 1800, 'api' => 1800, 'ai' => 2200];

    /** Per extra language (EUR excl. VAT), capped at three. */
    private const int PRICE_PER_LOCALE = 450;

    /** Design choice add-on (EUR excl. VAT). */
    private const array DESIGN = ['system' => 0, 'supplied' => 800, 'custom' => 2500];

    private const array TIMELINE = ['standard' => 1.0, 'rush' => 1.25, 'express' => 1.5];

    private const int PAGES_INCLUDED = 5;
    private const int PRICE_PER_EXTRA_PAGE = 120;

    /** Optional monthly maintenance (EUR excl. VAT), billed separately from the one-off build. */
    private const array MAINTENANCE = ['none' => 0, 'essential' => 49, 'serenity' => 99];

    /** Third maintenance tier of the plans page (EUR excl. VAT / month), used in JSON-LD only. */
    private const int MAINTENANCE_PREMIUM = 199;

    /** Managed-hosting tiers [name, plans line key, EUR excl. VAT / month]; mirror plans.hosting_1/3/4. */
    private const array HOSTING = [
        ['Standard', 'hosting_1', 29],
        ['Business', 'hosting_3', 59],
        ['Performance', 'hosting_4', 99],
    ];

    /** Design tiers [plans line key, EUR excl. VAT, one-off]; mirror plans.design_1/2/3. */
    private const array DESIGN_PLANS = [['design_1', 900], ['design_2', 2500], ['design_3', 4500]];

    /** Support tiers [plans line key, EUR excl. VAT, UN/CEFACT unit]; mirror plans.support_1/2/3. */
    private const array SUPPORT_PLANS = [['support_1', 95, 'HUR'], ['support_2', 190, 'MON'], ['support_3', 490, 'MON']];

    /** Official Belgian mileage rate (EUR/km), applied round-trip from Huy for on-site work. */
    private const float TRAVEL_PER_KM = 0.4761;

    private const float VAT_RATE = 0.21;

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
        private RateLimiterInterface $rateLimiter,
        private ArticleRepositoryInterface $articles,
        private LoggerInterface $logger,
    ) {
        parent::__construct($view, $urls, $translator, $i18n);
        $this->validator = new Validator();
    }

    /**
     * Log a rejected quote request, silent-accept gates included, so a caught prospect can be contacted;
     * the raw type only identifies the request. The IP serves bot-flood correlation; it is personal
     * data, so it goes only to the application log, rotated and deleted by production.
     *
     * @param array<string, mixed> $data
     */
    private function logReject(ServerRequestInterface $request, string $reason, array $data): void
    {
        $get = static fn(string $k): string => is_string($data[$k] ?? null) ? trim($data[$k]) : '';

        $this->logger->warning('Dev quote rejected: ' . $reason, [
            'form' => 'quote',
            'reason' => $reason,
            'locale' => $this->locale($request),
            'path' => $request->getUri()->getPath(),
            'ip' => $request->getServerParams()['REMOTE_ADDR'] ?? '',
            'email' => $get('email'),
            'type' => $get('type'),
            'deadline' => $get('deadline'),
        ]);
    }

    public function show(ServerRequestInterface $request): ResponseInterface
    {
        return $this->render($request, false, 200);
    }

    /** Legacy /development/quote: 301 to the plans URL in the request locale. */
    public function redirectToPlans(ServerRequestInterface $request): ResponseInterface
    {
        return $this->redirect($this->urls->route('quote', [], $this->locale($request)), 301);
    }

    public function submit(ServerRequestInterface $request): ResponseInterface
    {
        $data = self::formBody($request);
        $str = static fn(string $k): string => is_string($data[$k] ?? null) ? trim($data[$k]) : '';

        // CSRF is checked here, not by CsrfMiddleware, so a stale token re-renders the form with a
        // localized message (see ContactController::submit).
        $csrf = is_string($data['_csrf_token'] ?? null) ? $data['_csrf_token'] : $request->getHeaderLine('X-CSRF-Token');
        if (!$this->csrf->validate($csrf)) {
            $this->logReject($request, 'csrf', $data);

            return $this->render($request, false, 403, $this->translator->translate('errors.csrf_form'), $data);
        }

        $ip = $request->getServerParams()['REMOTE_ADDR'] ?? '';
        $ipHash = hash('sha256', is_string($ip) ? $ip : '');
        if ($this->rateLimiter->hit('quote.' . $ipHash)->exceeded()) {
            $this->logReject($request, 'rate_limit', $data);

            return $this->render($request, false, 429, $this->translator->translate('quote.error_rate'), $data);
        }

        // Honeypot and time-trap accept silently; the log line is the only trace if a real
        // browser ever autofills the trap.
        if ($str('ref_code') !== '') {
            $this->logReject($request, 'honeypot', $data);

            return $this->render($request, true, 200);
        }

        if (!$this->timeTrap->passes($str(TimeTrap::FIELD))) {
            $this->logReject($request, 'time_trap', $data);

            return $this->render($request, true, 200);
        }

        // Email is the only required field; the rest have safe defaults.
        $result = $this->validator->validate($data, ['email' => [new Required(), new Email()]]);
        if ($result->failed()) {
            return $this->render($request, false, 422, $this->translator->translate('quote.error_email'), $data);
        }

        // Content scorers only flag; the captcha is a hard gate only when a token was sent (see
        // FormSpamVerdict). The optional `note` body can add a score, never block.
        $captcha = $str(FormSpamVerdict::CAPTCHA_FIELD);
        $context = new AntiSpamContext(
            body: $str('note'),
            ipHash: $ipHash,
            formFields: $data,
            captchaToken: $captcha !== '' ? $captcha : null,
            submissionTimestamp: time(),
        );
        $verdict = FormSpamVerdict::from($this->antiSpam->evaluate($context), $captcha !== '');
        if ($verdict->hardFailed) {
            // The only gate that shows an error, and where an expired challenge token lands (a real
            // risk on a long calculator): logging whether a token was present tells "JS never ran"
            // from "token went stale".
            $this->logReject($request, $captcha === '' ? 'spam_no_captcha_token' : 'spam_captcha_invalid', $data);

            return $this->render($request, false, 422, $this->translator->translate('quote.error_spam'), $data);
        }

        $estimate = $this->estimate($data);

        // From and To are the same per-locale development address, so quotes land in that inbox.
        $devAddress = Contact::fromAddress('development', $this->locale($request));
        $summary = $this->summary($estimate, $str('email'), $str('note'), $str('deadline'), $str('audience'), $str('regime'));

        // The internal notification is French only; the acknowledgement uses the submission locale.
        // Money is in Belgian format.
        $locale = $this->locale($request);
        $fmt = static fn (int $n): string => number_format($n, 2, ',', '.') . ' €';
        $scopeTotal = 0;
        foreach ($estimate['scopeKeys'] as $k) {
            $scopeTotal += self::SCOPE[$k];
        }
        // Every priced choice gets its own line so the sum lands exactly on the net total; the
        // timeline multiplier becomes an explicit surcharge line (net - travel - subtotal).
        $subtotal = $estimate['base'] + $scopeTotal + $estimate['localesCost'] + $estimate['design'] + $estimate['pagesCost'];
        $timelineSurcharge = $estimate['net'] -$estimate['travel'] - $subtotal;
        $buildLines = function (string $loc) use ($estimate, $fmt, $timelineSurcharge): array {
            $t = fn (string $k): string => $this->translator->translate($k, [], $loc);
            $lines = [['label' => $t('quote.type_' . $estimate['type'] . '_name'), 'amount' => $fmt($estimate['base'])]];
            foreach ($estimate['scopeKeys'] as $k) {
                $lines[] = ['label' => $t('quote.scope_' . $k . '_name'), 'amount' => $fmt(self::SCOPE[$k])];
            }
            if ($estimate['localesCost'] > 0) {
                $lines[] = ['label' => $t('quote.i18n_label') . ' (×' . $estimate['locales'] . ')', 'amount' => $fmt($estimate['localesCost'])];
            }
            if ($estimate['design'] > 0) {
                $lines[] = ['label' => $t('quote.design_' . $estimate['designKey'] . '_name'), 'amount' => $fmt($estimate['design'])];
            }
            if ($estimate['pagesCost'] > 0) {
                $lines[] = ['label' => $t('quote.pages_label'), 'amount' => $fmt($estimate['pagesCost'])];
            }
            if ($timelineSurcharge !== 0) {
                $lines[] = ['label' => $t('quote.timeline_' . $estimate['timelineKey'] . '_name'), 'amount' => $fmt($timelineSurcharge)];
            }
            if ($estimate['travel'] > 0) {
                $lines[] = ['label' => $t('quote.travel_label'), 'amount' => $fmt($estimate['travel'])];
            }
            return $lines;
        };
        // Every choice, priced or not, so both parties can double-check the brief.
        $recap = function (string $loc) use ($estimate, $str): array {
            $t = fn (string $k): string => $this->translator->translate($k, [], $loc);
            $rows = [
                ['label' => $t('quote.step1_title'), 'value' => $t('quote.type_' . $estimate['type'] . '_name')],
                ['label' => $t('quote.pages_label'), 'value' => (string) $estimate['pages']],
                ['label' => $t('quote.i18n_label'), 'value' => (string) $estimate['locales']],
                ['label' => $t('quote.step3_title'), 'value' => $t('quote.design_' . $estimate['designKey'] . '_name')],
                ['label' => $t('emails.quote_dev_field_timeline'), 'value' => $t('quote.timeline_' . $estimate['timelineKey'] . '_name')],
            ];
            if ($estimate['travelKm'] > 0) {
                $rows[] = ['label' => $t('quote.travel_label'), 'value' => $estimate['travelKm'] . ' km'];
            }
            if ($estimate['maintenance'] > 0) {
                $rows[] = ['label' => $t('quote.maint_line'), 'value' => $t('quote.maint_' . $estimate['maintenanceKey'] . '_name')];
            }
            if ($str('deadline') !== '') {
                $rows[] = ['label' => $t('emails.quote_dev_field_deadline'), 'value' => $str('deadline')];
            }
            $aud = $str('audience');
            if (in_array($aud, ['b2b', 'b2c'], true)) {
                $rows[] = ['label' => $t('emails.quote_dev_field_audience'), 'value' => $t('quote.audience_' . $aud . '_name')];
            }
            $reg = $str('regime');
            if (in_array($reg, ['assujetti', 'franchise'], true)) {
                $rows[] = ['label' => $t('emails.quote_dev_field_regime'), 'value' => $t('quote.regime_' . $reg . '_name')];
            }
            return $rows;
        };
        $netText = $fmt($estimate['net']);
        $vatText = $fmt($estimate['vat']);
        $grossText = $fmt($estimate['gross']);
        $senderLocal = strtok($str('email'), '@') ?: $str('email');
        $submittedAt = new \DateTimeImmutable('now', new \DateTimeZone('Europe/Brussels'))->format('d/m/Y · H:i');

        $internalHtml = $this->view->render('emails.internal', [
            'tagLabel' => 'Devis développement', 'tagBg' => '#EAF0FE', 'tagBorder' => '#CBD9FA', 'tagColor' => '#0039CB',
            'submittedAt' => $submittedAt, 'name' => $str('email'), 'email' => $str('email'), 'phone' => null, 'phoneHref' => null,
            'fields' => array_merge(
                $recap('fr'),
                $str('note') !== '' ? [['label' => 'Note', 'value' => $str('note')]] : [],
            ),
            'lines' => $buildLines('fr'), 'net' => $netText, 'vat' => $vatText, 'gross' => $grossText,
            'firstName' => $senderLocal,
            'replyMailto' => 'mailto:' . $str('email') . '?subject=' . rawurlencode('Re: ' . $estimate['typeLabel']),
            'source' => '/development/plans',
        ]);

        $this->mail->raw(new Message(
            from: new Address($devAddress, 'lennyobez.com'),
            to: [new Address($devAddress, 'Lenny Obez')],
            subject: ($verdict->flagged() ? '[?] ' : '') . '[Quote] ' . self::headerSafe($estimate['typeLabel']) . ' ~ EUR ' . number_format($estimate['net'], 0, '.', ' ') . ' HTVA',
            replyTo: new Address(self::headerSafe($str('email')), self::headerSafe($str('email'))),
            htmlBody: $internalHtml,
            textBody: $summary,
            metadata: ['form' => 'quote', 'locale' => $this->locale($request), 'spam_score' => (string) $verdict->contentScore],
        ));

        // Acknowledgement only when not spam-flagged, to avoid backscatter.
        if (!$verdict->flagged()) {
            $ackHtml = $this->view->render('emails.quote-dev', [
                'projectType' => $estimate['typeLabel'],
                'lines' => $buildLines($locale),
                'recap' => $recap($locale),
                'net' => $netText, 'vat' => $vatText, 'gross' => $grossText,
                'logoUrl' => $this->baseUrl($request) . '/assets/email/monogram-dev.png',
                'homeUrl' => $this->baseUrl($request) . $this->urls->route('home', [], $locale),
                'contactUrl' => $this->baseUrl($request) . $this->urls->route('contact', [], $locale),
                'caseStudiesUrl' => $this->baseUrl($request) . $this->urls->route('development/case-studies', [], $locale),
            ]);
            $this->mail->raw(new Message(
                from: new Address($devAddress, 'Lenny Obez'),
                to: [new Address(self::headerSafe($str('email')), self::headerSafe($str('email')))],
                subject: $this->translator->translate('contact.ack_subject'),
                replyTo: new Address(Contact::EMAIL, 'Lenny Obez'),
                htmlBody: $ackHtml,
                textBody: $this->translator->translate('contact.ack_intro') . "\n\n--\n" . $summary . "\n--\n\n" . $this->translator->translate('contact.ack_outro'),
                metadata: ['form' => 'quote-ack', 'locale' => $this->locale($request)],
            ));
        }

        // Success trace: tells a quote that never reached the inbox apart from one never accepted,
        // and keeps the server-recomputed figure in case the price table later changes.
        $this->logger->info('Dev quote sent', [
            'form' => 'quote',
            'locale' => $locale,
            'type' => $estimate['type'],
            'email' => $str('email'),
            'net' => $estimate['net'],
            'flagged' => $verdict->flagged(),
            'spam_score' => $verdict->contentScore,
        ]);

        return $this->render($request, true, 200);
    }

    /**
     * Recompute the total from the submitted selections, ignoring any client-sent price; unknown values
     * fall back to safe defaults. `net` excludes VAT, `vat` is the VAT and `gross` includes it.
     *
     * @param array<string, mixed> $data
     *
     * @return array{type: string, typeLabel: string, base: int, scope: int, scopeKeys: list<string>, locales: int, localesCost: int, design: int, pages: int, pagesCost: int, timeline: float, travelKm: int, travel: int, net: int, vat: int, gross: int, maintenance: int, designKey: string, timelineKey: string, maintenanceKey: string, depositOnSigning: int, depositOnDesign: int, balanceOnLaunch: int}
     */
    private function estimate(array $data): array
    {
        $type = is_string($data['type'] ?? null) && isset(self::TYPE[$data['type']]) ? $data['type'] : 'vitrine';
        $base = self::TYPE[$type];

        // Payment is included in an e-commerce base and the CMS in a corporate one: the waived key
        // leaves the priced table, so it never shows as a paid line in the estimate emails.
        $available = self::SCOPE;
        if ($type === 'ecommerce') {
            unset($available['pay']);
        }
        if ($type === 'corporate') {
            unset($available['cms']);
        }
        $scopeRaw = $data['scope'] ?? [];
        $scopeIds = is_array($scopeRaw)
            ? array_map(static fn (mixed $v): string => is_scalar($v) ? (string) $v : '', $scopeRaw)
            : [];
        $selected = array_intersect_key($available, array_flip($scopeIds));
        $scope = (int) array_sum($selected);
        $selectedScope = array_keys($selected);

        $localesRaw = $data['locales'] ?? 0;
        $locales = is_numeric($localesRaw) ? max(0, min(3, (int) $localesRaw)) : 0;
        $localesCost = $locales * self::PRICE_PER_LOCALE;

        $designKey = is_string($data['design'] ?? null) && isset(self::DESIGN[$data['design']]) ? $data['design'] : 'system';
        $design = self::DESIGN[$designKey];

        $pagesRaw = $data['pages'] ?? self::PAGES_INCLUDED;
        $pages = is_numeric($pagesRaw) ? (int) $pagesRaw : self::PAGES_INCLUDED;
        $pages = max(1, min(50, $pages));
        $pagesCost = max(0, $pages - self::PAGES_INCLUDED) * self::PRICE_PER_EXTRA_PAGE;

        $timelineKey = is_string($data['timeline'] ?? null) && isset(self::TIMELINE[$data['timeline']]) ? $data['timeline'] : 'standard';
        $timeline = self::TIMELINE[$timelineKey];

        $kmRaw = $data['travel_km'] ?? 0;
        $km = is_numeric($kmRaw) ? max(0, min(2000, (int) $kmRaw)) : 0;
        $travel = (int) round($km * self::TRAVEL_PER_KM);

        $net = (int) round(($base + $scope + $localesCost + $design + $pagesCost) * $timeline + $travel);
        $vat = (int) round($net * self::VAT_RATE);
        $gross = $net + $vat;

        $maintenanceKey = is_string($data['maintenance'] ?? null) && isset(self::MAINTENANCE[$data['maintenance']]) ? $data['maintenance'] : 'none';

        // Staged deposit on the gross total; the final stage takes the rounding remainder.
        $depositOnSigning = (int) round($gross * 0.40);
        $depositOnDesign = (int) round($gross * 0.30);

        return [
            'type' => $type,
            'typeLabel' => $this->translator->translate('quote.type_' . $type . '_name'),
            'base' => $base,
            'scope' => $scope,
            'scopeKeys' => $selectedScope,
            'locales' => $locales,
            'localesCost' => $localesCost,
            'design' => $design,
            'pages' => $pages,
            'pagesCost' => $pagesCost,
            'timeline' => $timeline,
            'travelKm' => $km,
            'travel' => $travel,
            'net' => $net,
            'vat' => $vat,
            'gross' => $gross,
            'maintenance' => self::MAINTENANCE[$maintenanceKey],
            'designKey' => $designKey,
            'timelineKey' => $timelineKey,
            'maintenanceKey' => $maintenanceKey,
            'depositOnSigning' => $depositOnSigning,
            'depositOnDesign' => $depositOnDesign,
            'balanceOnLaunch' => $gross - $depositOnSigning - $depositOnDesign,
        ];
    }

    /**
     * @param array{type:string,typeLabel:string,base:int,scope:int,scopeKeys:list<string>,locales:int,localesCost:int,design:int,pages:int,pagesCost:int,timeline:float,travelKm:int,travel:int,net:int,vat:int,gross:int,maintenance:int,depositOnSigning:int,depositOnDesign:int,balanceOnLaunch:int} $e
     */
    private function summary(array $e, string $email, string $note, string $deadline, string $audience, string $regime): string
    {
        $lines = [
            'Email: ' . $email,
            'Client: ' . ($audience !== '' ? $audience : 'n/a') . ($regime !== '' ? ' / ' . $regime : ''),
            'Project type: ' . $e['typeLabel'] . ' (EUR ' . $e['base'] . ')',
            'Scope add-ons: ' . ($e['scopeKeys'] === [] ? 'none' : implode(', ', $e['scopeKeys'])) . ' (EUR ' . $e['scope'] . ')',
            'Extra languages: ' . $e['locales'] . ' (EUR ' . $e['localesCost'] . ')',
            'Design: EUR ' . $e['design'],
            'Pages: ' . $e['pages'] . ' (extra EUR ' . $e['pagesCost'] . ')',
            'Timeline multiplier: x' . $e['timeline'],
            'On-site travel: ' . $e['travelKm'] . ' km (EUR ' . $e['travel'] . ')',
            '',
            'Estimate excl. VAT (HTVA): EUR ' . number_format($e['net'], 0, '.', ' '),
            'VAT 21%: EUR ' . number_format($e['vat'], 0, '.', ' '),
            'Estimate incl. VAT (TVAC): EUR ' . number_format($e['gross'], 0, '.', ' '),
            'Deposit 40/30/30 (TVAC): EUR ' . $e['depositOnSigning'] . ' / ' . $e['depositOnDesign'] . ' / ' . $e['balanceOnLaunch'],
        ];
        if ($e['maintenance'] > 0) {
            $lines[] = 'Maintenance: EUR ' . $e['maintenance'] . '/month (HTVA)';
        }
        if ($deadline !== '') {
            $lines[] = 'Target date: ' . $deadline;
        }
        if ($note !== '') {
            $lines[] = '';
            $lines[] = $note;
        }

        return implode("\n", $lines);
    }

    /** @param array<string, mixed> $old Submitted values to re-populate after a failed submit. */
    private function render(ServerRequestInterface $request, bool $sent, int $status, string $formError = '', array $old = []): ResponseInterface
    {
        // Internal links block: the city and article slugs differ per locale, so they are appended
        // to the localized section prefix. Labels stay translation keys for the template.
        $loc = $this->locale($request);
        $servicesPrefix = $this->urls->route('development/services', [], $loc);
        $articlesBase = $this->urls->route('development/articles', [], $loc);
        $furtherReading = [
            'belgiumHref' => $this->urls->route('development/belgium', [], $loc),
            'cities' => array_map(
                static fn (string $id): array => [
                    'city' => \App\Support\ServiceAreas::cityName($id, $loc),
                    'href' => $servicesPrefix . '/' . \App\Support\ServiceAreas::slug($id, $loc),
                ],
                ['huy', 'liege', 'namur'],
            ),
            // Resolve the locale's own slug so the link is a direct 200, not a 301.
            'articles' => array_map(
                function (array $a) use ($articlesBase, $loc): array {
                    $article = $this->articles->find($a['slug'], $loc);
                    return ['href' => $articlesBase . '/' . ($article->slug ?? $a['slug']), 'labelKey' => $a['labelKey']];
                },
                [
                    ['slug' => 'combien-coute-un-site-internet-belgique', 'labelKey' => 'development.read_cost'],
                    ['slug' => 'refonte-ou-nouveau-site', 'labelKey' => 'development.read_refonte'],
                ],
            ),
        ];

        $data = $this->pageData($request, 'quote', [
            'section' => 'development',
            'metaTitle' => $this->translator->translate('seo.title_dev_plans'),
            'metaDescription' => $this->translator->translate('seo.plans'),
            'ogType' => 'website',
            'ogImage' => '/assets/og/development.png',
            'styles' => ['/assets/calendar.min.css'],
            'scripts' => ['/assets/quote.min.js', '/assets/calendar.min.js', '/assets/donut.min.js', '/assets/spectilt.min.js'],
            'csrfToken' => $this->csrf->getToken(),
            'timeTrapToken' => $this->timeTrap->issue(),
            'sent' => $sent,
            'formError' => $formError,
            'furtherReading' => $furtherReading,
            'old' => ['email' => is_string($old['email'] ?? null) ? $old['email'] : ''],
            'sectionBar' => ['world' => 'navigation.development', 'tagline' => 'sectionbar.plans', 'links' => $this->worldSectionLinks('development', $this->locale($request))],
        ], breadcrumbKey: 'navigation.quote', pageNode: [
            // Service, not a bare WebPage, so the page carries machine-readable pricing.
            '@type' => 'Service',
            'name' => $this->translator->translate('plans.service_name'),
            'serviceType' => 'Web development',
            'provider' => ['@id' => $this->baseUrl($request) . '/#org'],
            'about' => ['@id' => $this->baseUrl($request) . '/#lenny'],
            'hasOfferCatalog' => $this->offerCatalog(),
        ], breadcrumbAncestors: [
            // The route name `quote` is top-level but the page lives under Development, so the
            // ancestor is named explicitly.
            ['key' => 'development', 'label' => 'navigation.development'],
        ]);

        return $this->html($this->view->render('theme.quote.index', $data), $status);
    }

    /**
     * The OfferCatalog from the calculator's own constants plus the plans-page tiers, whose figures mirror
     * the `plans` translation catalog. Prices exclude VAT; monthly and hourly tiers use UN/CEFACT units.
     *
     * @return array<string, mixed>
     */
    private function offerCatalog(): array
    {
        $once = static fn (int $price): array => [
            '@type' => 'PriceSpecification',
            'price' => $price,
            'priceCurrency' => 'EUR',
            'valueAddedTaxIncluded' => false,
        ];
        $per = static fn (int $price, string $unitCode): array => [
            '@type' => 'UnitPriceSpecification',
            'price' => $price,
            'priceCurrency' => 'EUR',
            'valueAddedTaxIncluded' => false,
            'unitCode' => $unitCode,
        ];

        $build = [];
        foreach (self::TYPE as $type => $price) {
            $build[] = [
                '@type' => 'Offer',
                'name' => $this->translator->translate('quote.type_' . $type . '_name'),
                'priceSpecification' => $once($price),
            ];
        }

        $hosting = [];
        foreach (self::HOSTING as [$name, $key, $price]) {
            $hosting[] = [
                '@type' => 'Offer',
                'name' => $name,
                'description' => $this->translator->translate('plans.' . $key),
                'priceSpecification' => $per($price, 'MON'),
            ];
        }

        $maintenance = [];
        foreach (['essential', 'serenity'] as $tier) {
            $maintenance[] = [
                '@type' => 'Offer',
                'name' => $this->translator->translate('quote.maint_' . $tier . '_name'),
                'priceSpecification' => $per(self::MAINTENANCE[$tier], 'MON'),
            ];
        }
        $maintenance[] = [
            '@type' => 'Offer',
            'name' => 'Premium',
            'description' => $this->translator->translate('plans.maintenance_3'),
            'priceSpecification' => $per(self::MAINTENANCE_PREMIUM, 'MON'),
        ];

        // Offer.name is the tier label so each offer in a family is unique; validators report a
        // repeated family name as duplicated offers.
        $design = [];
        foreach (self::DESIGN_PLANS as [$key, $price]) {
            $design[] = [
                '@type' => 'Offer',
                'name' => $this->tierLabel($this->translator->translate('plans.' . $key)),
                'description' => $this->translator->translate('plans.' . $key),
                'priceSpecification' => $once($price),
            ];
        }

        $support = [];
        foreach (self::SUPPORT_PLANS as [$key, $price, $unit]) {
            $support[] = [
                '@type' => 'Offer',
                'name' => $this->tierLabel($this->translator->translate('plans.' . $key)),
                'description' => $this->translator->translate('plans.' . $key),
                'priceSpecification' => $per($price, $unit),
            ];
        }

        $family = fn (string $nameKey, array $offers): array => [
            '@type' => 'OfferCatalog',
            'name' => $this->translator->translate($nameKey),
            'itemListElement' => $offers,
        ];

        return [
            '@type' => 'OfferCatalog',
            'name' => $this->translator->translate('seo.h1_dev_plans'),
            'itemListElement' => [
                $family('plans.build_name', $build),
                $family('plans.hosting_name', $hosting),
                $family('plans.maintenance_name', $maintenance),
                $family('plans.design_name', $design),
                $family('plans.support_name', $support),
            ],
        ];
    }

    /**
     * The tier label of a plans line ("<tier> <preposition> <price>..."): the price tail is cut at the
     * connective preceding the amount, in all four locales. Without a price marker the full line is kept.
     */
    private function tierLabel(string $line): string
    {
        $label = trim((string) preg_replace('/\s+(?:from|at|d[eè]s|à|vanaf|voor|ab|zu)\s+.*$/iu', '', $line));

        return $label !== '' ? $label : $line;
    }
}
