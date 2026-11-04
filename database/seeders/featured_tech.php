<?php

declare(strict_types=1);

/**
 * Tech stacks of the featured case studies, kept in the technologies catalog and its pivot rather than in the
 * editorial JSON. Re-runnable: the catalog insert ignores conflicts and each project's pivot is rebuilt.
 * Run through database/seed.php, which loads the DB_* variables from .env.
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

// slug => name, in display order.
$stacks = [
    'site-gebel' => ['laravel' => 'Laravel', 'php' => 'PHP', 'postgresql' => 'PostgreSQL', 'redis' => 'Redis', 'openai' => 'OpenAI'],
    'site-caralliance' => ['php' => 'PHP', 'javascript' => 'JavaScript', 'hubspot' => 'HubSpot'],
    'mid-finance' => ['javascript' => 'JavaScript', 'php' => 'PHP'],
];

// The driver returns ids as integers or digit strings; anything else is a broken read, never id 0.
$toId = static function (mixed $id, string $what): int {
    if (is_string($id) && preg_match('/^\d+$/', $id) === 1) {
        $id = (int) $id;
    }
    if (!is_int($id)) {
        throw new UnexpectedValueException('Expected an integer id for ' . $what . '.');
    }

    return $id;
};

$ensureTech = $pdo->prepare('INSERT INTO technologies (slug, name) VALUES (?, ?) ON CONFLICT (slug) DO NOTHING');
$techId = $pdo->prepare('SELECT id FROM technologies WHERE slug = ?');
$projId = $pdo->prepare('SELECT id FROM projects WHERE slug = ?');
$clearLinks = $pdo->prepare('DELETE FROM project_technology WHERE project_id = ?');
$link = $pdo->prepare('INSERT INTO project_technology (project_id, technology_id, sort) VALUES (?, ?, ?) ON CONFLICT (project_id, technology_id) DO NOTHING');

foreach ($stacks as $slug => $techs) {
    $projId->execute([$slug]);
    $pid = $projId->fetchColumn();
    if ($pid === false) {
        echo "  SKIP {$slug}: project not found\n";
        continue;
    }
    $pid = $toId($pid, 'project ' . $slug);
    $clearLinks->execute([$pid]);
    $sort = 0;
    foreach ($techs as $tslug => $tname) {
        $ensureTech->execute([$tslug, $tname]);
        $techId->execute([$tslug]);
        $tid = $toId($techId->fetchColumn(), 'technology ' . $tslug);
        $link->execute([$pid, $tid, $sort++]);
    }
    echo "  {$slug} (id {$pid}): " . implode(', ', array_values($techs)) . "\n";
}
echo "done.\n";
