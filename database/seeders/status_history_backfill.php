<?php

declare(strict_types=1);

/**
 * Backfills the uptime history from launch to today, so the status strip starts at launch instead of empty; the
 * StatusController records each day from then on. Run after the migrations, through `composer seed -- --all`;
 * STATUS_SINCE and STATUS_MAIL_FIXED override the launch and mail-repair dates.
 */

$dsn = sprintf(
    'pgsql:host=%s;port=%s;dbname=%s',
    getenv('DB_HOST') ?: '127.0.0.1',
    getenv('DB_PORT') ?: '5432',
    getenv('DB_DATABASE') ?: 'lennyobez',
);
$pdo = new PDO($dsn, getenv('DB_USERNAME') ?: 'lennyobez_app', getenv('DB_PASSWORD') ?: '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
]);

// Service keys must match StatusController::SERVICE_LABELS. Mail counts as down until $mailFixedFrom and the
// galleries as degraded throughout the progressive launch; the other services are healthy.
$launch = new DateTimeImmutable(getenv('STATUS_SINCE') ?: '2026-06-27');
$today = new DateTimeImmutable('today');
$mailFixedFrom = new DateTimeImmutable(getenv('STATUS_MAIL_FIXED') ?: '2026-06-30');

if ($launch > $today) {
    fwrite(STDERR, "Launch date {$launch->format('Y-m-d')} is in the future; nothing to do.\n");
    exit(1);
}

// DO UPDATE, not DO NOTHING: the backfill is the authoritative baseline, so a re-run corrects an earlier seed.
$ins = $pdo->prepare(
    'INSERT INTO status_history (service, day, status) VALUES (?, ?, ?) '
    . 'ON CONFLICT (service, day) DO UPDATE SET status = EXCLUDED.status',
);

$days = 0;
$inserted = 0;
for ($d = $launch; $d <= $today; $d = $d->modify('+1 day')) {
    $day = $d->format('Y-m-d');
    ++$days;
    $statuses = [
        'website' => 'healthy',
        'application' => 'healthy',
        'database' => 'healthy',
        'mail' => $d >= $mailFixedFrom ? 'healthy' : 'unhealthy',
        'galleries' => 'degraded',
    ];
    foreach ($statuses as $svc => $status) {
        $ins->execute([$svc, $day, $status]);
        $inserted += $ins->rowCount();
    }
}

printf(
    "Backfilled %s -> %s: %d day(s); mail down until %s, galleries degraded throughout; %d row(s) written.\n",
    $launch->format('Y-m-d'),
    $today->format('Y-m-d'),
    $days,
    $mailFixedFrom->format('Y-m-d'),
    $inserted,
);
