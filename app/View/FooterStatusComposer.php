<?php

declare(strict_types=1);

namespace App\View;

use Psr\SimpleCache\CacheInterface;
use Pulsar\Database\ConnectionManagerInterface;
use Pulsar\View\Engine\ViewContext;
use Throwable;

use function is_string;

/**
 * View composer for the footer status pill: the worst status recorded for the latest day, from the table
 * StatusController maintains, so the footer and /status never contradict. Cached a few minutes; any
 * failure degrades to a neutral label, never a false green. Registered in routes/web.php.
 */
final readonly class FooterStatusComposer
{
    private const string CACHE_KEY = 'footer.system_status';

    /** A few minutes: fresh enough for a footer pill, cheap enough for every page. */
    private const int CACHE_TTL = 300;

    /** Severity rank, mirroring StatusController::RANK. */
    private const array RANK = ['healthy' => 0, 'degraded' => 1, 'unhealthy' => 2];

    /** State => footer label translation key (BEM modifier shares the state name). */
    private const array LABELS = [
        'healthy' => 'navigation.systems_operational',
        'degraded' => 'navigation.systems_degraded',
        'unhealthy' => 'navigation.systems_down',
        'unknown' => 'navigation.systems_status',
    ];

    public function __construct(
        private ConnectionManagerInterface $connections,
        private ?CacheInterface $cache,
    ) {}

    /**
     * @return array{systemStatus: string, systemStatusLabel: string}
     */
    public function __invoke(ViewContext $context): array
    {
        $state = $this->cachedState();

        return [
            'systemStatus' => $state,
            'systemStatusLabel' => self::LABELS[$state],
        ];
    }

    /** The current state, from the cache when fresh, else recomputed and stored. */
    private function cachedState(): string
    {
        try {
            $cached = $this->cache?->get(self::CACHE_KEY);

            if (is_string($cached) && isset(self::LABELS[$cached])) {
                return $cached;
            }
        } catch (Throwable) {
            // Cache read is best-effort; fall through to the query.
        }

        $state = $this->queryState();

        try {
            $this->cache?->set(self::CACHE_KEY, $state, self::CACHE_TTL);
        } catch (Throwable) {
            // Best-effort write: next render just queries again.
        }

        return $state;
    }

    /**
     * Worst status recorded for the most recent day in status_history. The table
     * is written on /status visits, so the latest day stands in for "today" when
     * nobody has opened the status page yet. No rows or any DB error => 'unknown'.
     */
    private function queryState(): string
    {
        try {
            $result = $this->connections->connection()->query(
                'SELECT status FROM status_history WHERE day = (SELECT MAX(day) FROM status_history)',
            );

            $worst = null;
            foreach ($result->rows as $row) {
                $status = $row->getString('status');

                if (!isset(self::RANK[$status])) {
                    continue;
                }
                if ($worst === null || self::RANK[$status] > self::RANK[$worst]) {
                    $worst = $status;
                }
            }

            return $worst ?? 'unknown';
        } catch (Throwable) {
            // DB unavailable or table missing: neutral, never a false green.
            return 'unknown';
        }
    }
}
