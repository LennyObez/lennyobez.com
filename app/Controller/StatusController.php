<?php

declare(strict_types=1);

namespace App\Controller;

use DateTimeImmutable;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\SimpleCache\CacheInterface;
use Pulsar\Config\I18nConfig;
use Pulsar\Database\ConnectionManagerInterface;
use Pulsar\I18n\Locale\LocalizedUrlGenerator;
use Pulsar\I18n\TranslatorInterface;
use Pulsar\Resilience\HealthCheck\CacheHealthCheck;
use Pulsar\Resilience\HealthCheck\DatabaseHealthCheck;
use Pulsar\Resilience\HealthCheck\HealthCheckRunnerInterface;
use Pulsar\View\Engine\TemplateEngineInterface;

use function in_array;
use function is_array;

/**
 * Public status page of the customer-facing services, mapped from live health probes where one exists;
 * the framework's internal checks never surface here. The uptime strip is recorded history (each visit
 * stores the day's worst status), and a day without a sample renders as "no data", never green.
 */
final readonly class StatusController extends PageController
{
    /** Days shown in the uptime strip. */
    private const int WINDOW = 90;

    /** Severity rank so a single bad sample marks the whole day. */
    private const array RANK = ['healthy' => 0, 'degraded' => 1, 'unhealthy' => 2];

    /** Public services in display order: stable id => localized label key. */
    private const array SERVICE_LABELS = [
        'website' => 'status.svc_website',
        'application' => 'status.svc_application',
        'database' => 'status.svc_database',
        'mail' => 'status.svc_mail',
        'galleries' => 'status.svc_galleries',
    ];

    public function __construct(
        TemplateEngineInterface $view,
        LocalizedUrlGenerator $urls,
        TranslatorInterface $translator,
        I18nConfig $i18n,
        private HealthCheckRunnerInterface $health,
        private ConnectionManagerInterface $connections,
        private CacheInterface $cache,
    ) {
        parent::__construct($view, $urls, $translator, $i18n);
    }

    public function index(ServerRequestInterface $request): ResponseInterface
    {
        $this->registerChecks();
        $report = $this->health->runAll();

        $probe = [];
        foreach ($report->results as $result) {
            $probe[$result->name] = $result->status->value;
        }
        $statusOf = static fn(string $name): string => $probe[$name] ?? 'healthy';

        // Services without a live probe are declared operational, and the page says so. Mail's
        // state derives from its recorded recovery date, so the uptime bar and the state label
        // agree on any given day.
        $mailHealthy = $report->generatedAt >= new DateTimeImmutable('2026-06-30');

        $services = [
            ['id' => 'website', 'status' => 'healthy'],
            ['id' => 'application', 'status' => $this->worst($statusOf('cache'), $statusOf('disk'))],
            ['id' => 'database', 'status' => $statusOf('database')],
            ['id' => 'mail', 'status' => $mailHealthy ? 'healthy' : 'unhealthy'],
            // Some gallery images are still placeholders; set to 'healthy' once the media is final.
            ['id' => 'galleries', 'status' => 'degraded'],
        ];

        $now = $report->generatedAt;
        $today = $now->format('Y-m-d');
        $history = $this->recordHistory($services, $now, $today);
        $dates = $this->windowDates($now);
        $locale = $this->locale($request);

        // Month names come from scalar keys: the i18n catalog cannot resolve array values.
        $months = [];
        $monthsShort = [];
        for ($m = 1; $m <= 12; ++$m) {
            $months[$m] = $this->translator->translate('status.month_' . $m);
            $monthsShort[$m] = $this->translator->translate('status.month_s_' . $m);
        }

        $operational = $this->translator->translate('status.operational');
        $degraded = $this->translator->translate('status.degraded');
        $down = $this->translator->translate('status.down');

        $overallStatus = 'healthy';
        foreach ($services as $service) {
            $overallStatus = $this->worst($overallStatus, $service['status']);
        }
        $isOk = $overallStatus === 'healthy';

        $checks = [];
        $healthyTotal = 0;
        $trackedTotal = 0;

        foreach ($services as $service) {
            $svcHistory = $history[$service['id']] ?? [];

            $bars = [];
            $tracked = 0;
            $healthyDays = 0;

            foreach ($dates as $d) {
                $sample = $svcHistory[$d] ?? null;

                if ($sample === null) {
                    $bars[] = ['state' => 'nodata', 'date' => $d, 'label' => $this->dayLabel($d, $months, $locale), 'today' => $d === $today];
                    continue;
                }

                ++$tracked;
                $state = match ($sample) {
                    'unhealthy' => 'down',
                    'degraded' => 'degraded',
                    default => 'up',
                };

                // A degraded day counts as available; the bars carry the nuance, and the formula
                // is documented on the page (status.how_note).
                if ($state !== 'down') {
                    ++$healthyDays;
                }

                $bars[] = ['state' => $state, 'date' => $d, 'label' => $this->dayLabel($d, $months, $locale), 'today' => $d === $today];
            }

            $healthyTotal += $healthyDays;
            $trackedTotal += $tracked;

            $cur = $service['status'];

            // A label "Name (detail)" splits into the name and a technical detail.
            $label = $this->translator->translate(self::SERVICE_LABELS[$service['id']]);
            $nameShort = $label;
            $tech = '';
            if (preg_match('/^(.*?)\s*\((.+)\)$/u', $label, $m) === 1) {
                $nameShort = $m[1];
                $tech = $m[2];
            }

            $checks[] = [
                'name' => $label,
                'nameShort' => $nameShort,
                'tech' => $tech,
                // German keeps its capitalised nouns mid-sentence (Website, Anwendung).
                'daysAria' => sprintf($this->translator->translate('status.days_aria'), $locale === 'de' ? $nameShort : mb_strtolower($nameShort)),
                'state' => $cur === 'unhealthy' ? $down : ($cur === 'degraded' ? $degraded : $operational),
                'down' => $cur !== 'healthy',
                'stateKey' => $cur,
                'bars' => $bars,
                'uptime' => $tracked > 0 ? $this->formatPercent($healthyDays / $tracked * 100) : null,
                'tracked' => $tracked,
            ];
        }

        $overallUptime = $trackedTotal > 0 ? $this->formatPercent($healthyTotal / $trackedTotal * 100) : null;
        $incidents = $this->buildIncidents($history, $today, $months, $locale);

        // The banner reads live checks while incidents come from history; when the history store
        // itself is down the two would contradict, so a live non-healthy service missing from the
        // list is surfaced as an ongoing incident.
        $listedServices = array_column($incidents, 'service');
        foreach ($checks as $check) {
            if ($check['stateKey'] === 'healthy' || in_array($check['name'], $listedServices, true)) {
                continue;
            }
            array_unshift($incidents, [
                'service' => $check['name'],
                'serviceInline' => $locale === 'de' ? $check['name'] : mb_strtolower($check['name']),
                'date' => $this->translator->translate('status.since') . ' ' . $this->dayLabel($today, $months, $locale),
                'state' => $check['state'],
                'stateKey' => $check['stateKey'],
                'desc' => '',
                'ongoing' => true,
                'durationDays' => 1,
                'durationLabel' => $this->translator->translate('status.day_one'),
                'sort' => $today,
            ]);
        }

        // An incident whose last bad day is today shows as resolved once the service has recovered
        // live; the day cell keeps the bad state.
        foreach ($incidents as &$incident) {
            if (empty($incident['ongoing'])) {
                continue;
            }
            foreach ($checks as $check) {
                if ($check['name'] === $incident['service'] && $check['stateKey'] === 'healthy') {
                    $incident['ongoing'] = false;
                    break;
                }
            }
        }
        unset($incident);

        // Days since the last non-healthy day across all services; null when the window is clean.
        $lastBad = null;
        foreach ($history as $days) {
            foreach ($days as $d => $s) {
                if ($s !== 'healthy' && ($lastBad === null || $d > $lastBad)) {
                    $lastBad = $d;
                }
            }
        }
        $sinceDays = $lastBad === null
            ? null
            : (new \DateTimeImmutable($today))->diff(new \DateTimeImmutable($lastBad))->days;

        // Month ticks on the first column and on each first-of-month column of the grid.
        $ticks = [];
        foreach ($dates as $i => $d) {
            $col = $i + 1;
            if ($col === 1 || substr($d, 8, 2) === '01') {
                $ticks[] = ['col' => $col, 'label' => $monthsShort[(int) substr($d, 5, 2)] ?? ''];
            }
        }

        // Service named by the down/degraded banner variant (worst first).
        $downService = null;
        foreach ($checks as $check) {
            if ($check['stateKey'] !== 'healthy' && ($downService === null || $check['stateKey'] === $overallStatus)) {
                $downService = $check['nameShort'];
            }
        }

        // Banner sub-line: check time plus either the clean streak or "other services are fine".
        $sinceLine = match (true) {
            $sinceDays === null => $this->translator->translate('status.since_clean_window'),
            $sinceDays === 1 => $this->translator->translate('status.since_clean_one'),
            $sinceDays >= 2 => sprintf($this->translator->translate('status.since_clean_days'), $sinceDays),
            default => null, // A non-healthy day today: no clean streak to state.
        };
        $bannerSub = sprintf($this->translator->translate('status.checked_today_at'), $now->format('H:i'))
            . ($isOk
                ? ($sinceLine !== null ? ' · ' . $sinceLine : '')
                : ' · ' . $this->translator->translate('status.others_ok'));

        // FR/NL/DE use a decimal comma, like the rest of the site copy.
        if (in_array($locale, ['fr', 'nl', 'de'], true)) {
            $overallUptime = $overallUptime === null ? null : str_replace('.', ',', $overallUptime);
            foreach ($checks as &$c) {
                $c['uptime'] = $c['uptime'] === null ? null : str_replace('.', ',', $c['uptime']);
            }
            unset($c);
        }

        $html = $this->view->render('theme.status.index', $this->pageData($request, 'status', [
            'section' => 'neutral',
            'pageTitle' => 'navigation.status',
            'metaDescription' => $this->translator->translate('seo.status'),
            'metaRobots' => 'noindex, follow',
            'ogType' => 'website',
            'isOk' => $isOk,
            'overall' => $overallStatus,
            'headline' => $isOk
                ? $this->translator->translate('status.all_operational')
                : ($downService !== null
                    ? sprintf($this->translator->translate('status.incident_on'), $downService)
                    : ($overallStatus === 'degraded'
                        ? $this->translator->translate('status.partial_degradation')
                        : $this->translator->translate('status.major_outage'))),
            'bannerSub' => $bannerSub,
            'checks' => $checks,
            'overallUptime' => $overallUptime,
            'windowDays' => self::WINDOW,
            'incidents' => $incidents,
            'checkedAtLabel' => $now->format('Y-m-d H:i:s e'),
            'checkedTime' => $now->format('H:i'),
            'sinceDays' => $sinceDays,
            'ticks' => $ticks,
            'downService' => $downService,
            'styles' => ['/assets/status.min.css'],
            'scripts' => ['/assets/status.min.js'],
            'sectionBar' => [
                'world' => 'navigation.status',
                'tagline' => 'sectionbar.status',
                'links' => [
                    ['label' => $this->translator->translate('navigation.home'), 'href' => $this->urls->route('home', [], $this->locale($request))],
                    ['label' => $this->translator->translate('navigation.colophon'), 'href' => $this->urls->route('colophon', [], $this->locale($request))],
                    ['label' => $this->translator->translate('navigation.contact'), 'href' => $this->urls->route('contact', [], $this->locale($request))],
                ],
            ],
        ], breadcrumbKey: 'navigation.status', pageNode: [
            '@type' => 'WebPage',
            'name' => 'Status · Lenny Obez',
            'description' => 'Live operational status of lennyobez.com and its services.',
        ]));

        return $this->html($html);
    }

    /**
     * Merge today's statuses into the rolling daily history and persist it. The worst status of the day
     * wins, so a brief incident is not erased by a later healthy sample.
     *
     * @param list<array{id: string, status: string}> $services
     * @return array<string, array<string, string>>
     */
    private function recordHistory(array $services, DateTimeImmutable $now, string $today): array
    {
        $conn = $this->connections->connection();
        $cutoff = $now->modify('-' . (self::WINDOW - 1) . ' days')->format('Y-m-d');

        // A durable table, so history survives cache clears. Named bindings and portable SQL run on
        // both SQLite and PostgreSQL; the day is trimmed in case a driver appends a time.
        $history = [];
        try {
            $res = $conn->query(
                'SELECT service, day, status FROM status_history WHERE day >= :cutoff',
                ['cutoff' => $cutoff],
            );
            foreach ($res->rows as $row) {
                $day = substr($row->getString('day'), 0, 10);
                $history[$row->getString('service')][$day] = $row->getString('status');
            }
        } catch (\Throwable) {
            // Table missing or DB unavailable: degrade to no-data, never fabricate green.
            return [];
        }

        foreach ($services as $service) {
            $id = $service['id'];
            $cur = $service['status'];
            $prev = $history[$id][$today] ?? 'healthy';
            $worst = (self::RANK[$cur] ?? 0) >= (self::RANK[$prev] ?? 0) ? $cur : $prev;
            $history[$id][$today] = $worst;

            try {
                $conn->execute(
                    'INSERT INTO status_history (service, day, status) VALUES (:service, :day, :status) '
                    . 'ON CONFLICT (service, day) DO UPDATE SET status = EXCLUDED.status',
                    ['service' => $id, 'day' => $today, 'status' => $worst],
                );
            } catch (\Throwable) {
                // Best-effort write: a failed sample only leaves a gap.
            }
        }

        // Lazy trim of anything older than the window.
        try {
            $conn->execute('DELETE FROM status_history WHERE day < :cutoff', ['cutoff' => $cutoff]);
        } catch (\Throwable) {
        }

        return $history;
    }

    /**
     * The window's dates, oldest first, as 'Y-m-d'.
     *
     * @return list<string>
     */
    private function windowDates(DateTimeImmutable $now): array
    {
        $dates = [];

        for ($i = self::WINDOW - 1; $i >= 0; --$i) {
            $dates[] = $now->modify("-{$i} days")->format('Y-m-d');
        }

        return $dates;
    }

    /**
     * One entry per service with any non-healthy day, newest first: ongoing ("since X") when its last
     * bad day is today, otherwise a closed date range.
     *
     * @param array<string, array<string, string>> $history
     * @param array<int, string> $months
     * @return list<array{service: string, date: string, state: string, desc: string, sort: string}>
     */
    private function buildIncidents(array $history, string $today, array $months = [], string $locale = 'en'): array
    {
        $degraded = $this->translator->translate('status.degraded');
        $down = $this->translator->translate('status.down');
        $sinceLabel = $this->translator->translate('status.since');
        $incidents = [];

        foreach ($history as $id => $days) {
            $labelKey = self::SERVICE_LABELS[$id] ?? null;

            if ($labelKey === null) {
                continue;
            }

            $bad = array_filter($days, static fn(string $status): bool => $status !== 'healthy');

            if ($bad === []) {
                continue;
            }

            $dates = array_keys($bad);
            sort($dates);
            $from = $dates[0];
            $to = $dates[array_key_last($dates)];

            // A same-month range names the month only once.
            $fromLabel = $months === [] ? $from : $this->dayLabel($from, $months, $locale);
            $toLabel = $months === [] ? $to : $this->dayLabel($to, $months, $locale);
            if ($months !== [] && $from !== $to && substr($from, 0, 7) === substr($to, 0, 7)) {
                $fromLabel = $this->dayLabel($from, [], $locale);
            }
            $ongoing = $to >= $today;
            $dateLabel = $ongoing
                ? $sinceLabel . ' ' . $fromLabel
                : ($from === $to ? $fromLabel : $fromLabel . ' – ' . $toLabel);
            $badDays = count($dates);

            // translate() returns the key on a miss, which means no description for this service.
            $descKey = 'status.incident_' . $id . '_desc';
            $desc = $this->translator->translate($descKey);
            $desc = $desc === $descKey ? '' : $desc;

            $stateKey = in_array('unhealthy', $bad, true) ? 'unhealthy' : 'degraded';

            $serviceLabel = $this->translator->translate($labelKey);
            $incidents[] = [
                'service' => $serviceLabel,
                // Mid-sentence form: lowercased except in German, whose nouns keep their capital.
                'serviceInline' => $locale === 'de' ? $serviceLabel : mb_strtolower($serviceLabel),
                'date' => $dateLabel,
                'state' => $stateKey === 'unhealthy' ? $down : $degraded,
                'stateKey' => $stateKey,
                'desc' => $desc,
                'ongoing' => $ongoing,
                'durationDays' => $badDays,
                'durationLabel' => $badDays === 1
                    ? $this->translator->translate('status.day_one')
                    : sprintf($this->translator->translate('status.days_many'), $badDays),
                // Sorted by last bad day, so an ongoing incident ranks above a resolved one.
                'sort' => $to,
            ];
        }

        usort($incidents, static fn(array $a, array $b): int => $b['sort'] <=> $a['sort']);

        return $incidents;
    }

    /** Worst (most severe) of the given statuses. */
    private function worst(string ...$statuses): string
    {
        $worst = 'healthy';

        foreach ($statuses as $status) {
            if ((self::RANK[$status] ?? 0) > (self::RANK[$worst] ?? 0)) {
                $worst = $status;
            }
        }

        return $worst;
    }

    /** Trim trailing zeros: 100, 99.9, 99.98. */
    private function formatPercent(float $value): string
    {
        return rtrim(rtrim(number_format($value, 2, '.', ''), '0'), '.');
    }

    /**
     * Localized day label for a Y-m-d date: French writes the first of the month as an ordinal and
     * German adds the ordinal dot. Used for the day-cell aria-labels and the incident dates.
     *
     * @param array<int, string> $months
     */
    private function dayLabel(string $date, array $months, string $locale): string
    {
        $day = (int) substr($date, 8, 2);
        $month = $months[(int) substr($date, 5, 2)] ?? '';

        $dayLabel = match (true) {
            $locale === 'fr' && $day === 1 => '1er',
            $locale === 'de' => $day . '.',
            default => (string) $day,
        };

        return trim($dayLabel . ' ' . $month);
    }

    /**
     * Register the database and cache checks, which the framework does not auto-register (disk it does).
     * Guarded by names() so a persistent runtime does not double-register across requests.
     */
    private function registerChecks(): void
    {
        $names = $this->health->names();

        if (!in_array('database', $names, true)) {
            $this->health->register(new DatabaseHealthCheck($this->connections));
        }
        if (!in_array('cache', $names, true)) {
            $this->health->register(new CacheHealthCheck($this->cache));
        }
    }
}
