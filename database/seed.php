<?php

declare(strict_types=1);

/**
 * Usage: composer seed [-- --no-import | --all]  (--no-import keeps current data, --all adds the uptime backfill).
 * The snapshot truncates and restores the content tables, so the seeders must run after it or their rows are wiped.
 * Runtime tables (status history, appointments, newsletter subscribers) are outside the snapshot and never touched.
 */

$root = dirname(__DIR__);
$cliArgs = $_SERVER['argv'] ?? null;
if (!is_array($cliArgs)) {
    throw new RuntimeException('database/seed.php runs from the command line only: no argv was received.');
}
$flag = static fn (string $name): bool => in_array($name, $cliArgs, true);

// The seeders read getenv(), so .env has to reach the process environment first.
// Real environment variables win, which keeps prod overrides working.
$envFile = $root . '/.env';
if (is_file($envFile)) {
    // An unreadable .env would otherwise seed with the fallback credentials, against the wrong database.
    $envLines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($envLines === false) {
        throw new RuntimeException('Cannot read ' . $envFile . '.');
    }
    foreach ($envLines as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
            continue;
        }
        [$key, $value] = explode('=', $line, 2);
        $key = trim($key);
        if (getenv($key) === false) {
            putenv($key . '=' . trim(trim($value), "\"'"));
        }
    }
}

$failed = 0;

if (!$flag('--no-import')) {
    $dump = $root . '/database/import/content.sql';
    printf('  IMPORT %-31s', basename($dump));
    try {
        if (!is_file($dump)) {
            throw new RuntimeException('file not found: ' . $dump);
        }
        $sql = file_get_contents($dump);
        if ($sql === false) {
            throw new RuntimeException('cannot read ' . $dump);
        }

        // Lets a newer pg_dump load into an older server: drop psql-only meta-commands, a setting older servers
        // lack, and the superuser-only session_replication_role (safe: no user triggers, rows come parent-first).
        // The file is one transaction, so a constraint violation rolls everything back.
        $sql = (string) preg_replace(
            ['/^\\\\(un)?restrict\b.*$/m', '/^SET (session_replication_role|transaction_timeout)\b.*$/m'],
            '',
            $sql,
        );

        $pdo = new PDO(
            sprintf(
                'pgsql:host=%s;port=%s;dbname=%s',
                getenv('DB_HOST') ?: '127.0.0.1',
                getenv('DB_PORT') ?: '5432',
                getenv('DB_DATABASE') ?: 'lennyobez',
            ),
            getenv('DB_USERNAME') ?: 'lennyobez_app',
            getenv('DB_PASSWORD') ?: '',
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION],
        );
        $pdo->exec($sql);
        printf('%d instructions%s', substr_count($sql, 'INSERT INTO'), PHP_EOL);
    } catch (Throwable $e) {
        ++$failed;
        printf('%s  FAILED: %s%s', PHP_EOL, $e->getMessage(), PHP_EOL);

        // session_replication_role is superuser-only: the application role needs it granted once.
        if (str_contains($e->getMessage(), 'session_replication_role')) {
            echo '  The application role cannot set this parameter. Run once as a superuser:' . PHP_EOL;
            echo '    GRANT SET ON PARAMETER session_replication_role TO ' . (getenv('DB_USERNAME') ?: 'lennyobez_app') . ';' . PHP_EOL;
            echo '  (PostgreSQL 15+. On older servers, import content.sql as a superuser.)' . PHP_EOL;
        }

        echo '  Seeders skipped: running them on a failed import would leave a partial state.' . PHP_EOL;
        exit(1);
    }
}

// Order matters: case_studies upserts onto the project rows content_seed creates. Each seeder runs in its own
// closure because they all declare $pdo and $dsn at top level.
$seeders = ['content_seed.php', 'featured_tech.php', 'case_studies.php'];
if ($flag('--all')) {
    $seeders[] = 'status_history_backfill.php';
}

foreach ($seeders as $seeder) {
    $path = __DIR__ . '/seeders/' . $seeder;
    if (!is_file($path)) {
        printf('  SKIP   %-31s not found%s', $seeder, PHP_EOL);
        continue;
    }

    printf('  RUN    %-31s', $seeder);
    try {
        (static function () use ($path): void {
            require $path;
        })();
        echo PHP_EOL;
    } catch (Throwable $e) {
        ++$failed;
        printf('%s  FAILED: %s%s', PHP_EOL, $e->getMessage(), PHP_EOL);
    }
}

exit($failed === 0 ? 0 : 1);
