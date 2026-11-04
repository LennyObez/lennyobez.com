<?php

declare(strict_types=1);

/**
 * Fills the editorial content (translations and facts) of existing project rows, matched by slug; re-runnable, it
 * replaces both per project. Run through database/seed.php, which loads the DB_* variables from .env.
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

// Generated case studies first, then the hand-written ones.
$data = [];
foreach ([__DIR__ . '/data/case_studies.json', __DIR__ . '/data/case_studies_manual.json'] as $file) {
    if (is_file($file)) {
        // A present file that cannot be read or parsed stops the run: skipping it would seed a partial catalog.
        $raw = file_get_contents($file);
        if ($raw === false) {
            throw new RuntimeException('Cannot read ' . $file . '.');
        }
        try {
            $part = json_decode($raw, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException $e) {
            throw new UnexpectedValueException(basename($file) . ' is not valid JSON: ' . $e->getMessage(), 0, $e);
        }
        if (!is_array($part) || !array_is_list($part)) {
            throw new UnexpectedValueException(sprintf('%s must hold a list of case studies, %s given.', basename($file), get_debug_type($part)));
        }
        $data = array_merge($data, $part);
    }
}
$locales = ['fr', 'en', 'nl', 'de'];

// The JSON is hand-edited: a field is read only through these checks, so a mistyped entry stops the run with the
// entry and field named, instead of writing a wrong value. Absent and null both read as null, as before.
/** @param array<mixed> $row */
$stringField = static function (array $row, string $key, string $where): ?string {
    $value = $row[$key] ?? null;
    if ($value !== null && !is_string($value)) {
        throw new UnexpectedValueException(sprintf('%s: "%s" must be a string, %s given.', $where, $key, get_debug_type($value)));
    }

    return $value;
};
/**
 * @param array<mixed> $row
 * @return array<mixed>|null
 */
$arrayField = static function (array $row, string $key, string $where): ?array {
    $value = $row[$key] ?? null;
    if ($value !== null && !is_array($value)) {
        throw new UnexpectedValueException(sprintf('%s: "%s" must be an object or a list, %s given.', $where, $key, get_debug_type($value)));
    }

    return $value;
};
// No row gives null; an id that is neither an integer nor a digit string (the driver's two forms) is an error.
$fetchId = static function (string $sql) use ($pdo): ?int {
    $statement = $pdo->query($sql);
    if ($statement === false) {
        throw new RuntimeException('Query failed: ' . $sql);
    }
    $id = $statement->fetchColumn();
    if ($id === false) {
        return null;
    }
    if (is_string($id) && preg_match('/^\d+$/', $id) === 1) {
        $id = (int) $id;
    }
    if (!is_int($id)) {
        throw new UnexpectedValueException('Expected an integer id from: ' . $sql);
    }

    return $id;
};

$applied = 0;
$missing = [];

foreach ($data as $index => $f) {
    if (!is_array($f)) {
        throw new UnexpectedValueException(sprintf('Case study %s must be an object, %s given.', $index, get_debug_type($f)));
    }
    $slug = $stringField($f, 'slug', 'Case study ' . $index);
    if ($slug === null) {
        throw new UnexpectedValueException(sprintf('Case study %s has no slug.', $index));
    }
    $where = 'Case study ' . $slug;
    $pid = $fetchId('SELECT id FROM projects WHERE slug=' . $pdo->quote($slug));
    if ($pid === null) {
        $missing[] = $slug;
        continue;
    }

    $translations = $arrayField($f, 'translations', $where) ?? [];
    $delT = $pdo->prepare('DELETE FROM project_translations WHERE project_id=? AND locale=?');
    $insT = $pdo->prepare('INSERT INTO project_translations (project_id, locale, title, excerpt, body) VALUES (?,?,?,?,?)');
    foreach ($locales as $loc) {
        $t = $arrayField($translations, $loc, $where . ' translations');
        if ($t === null) {
            continue;
        }
        $tWhere = $where . ' translations.' . $loc;
        $delT->execute([$pid, $loc]);
        $insT->execute([$pid, $loc, $stringField($t, 'title', $tWhere), $stringField($t, 'excerpt', $tWhere), $stringField($t, 'body', $tWhere)]);
    }

    $pdo->prepare('DELETE FROM project_fact_translations WHERE fact_id IN (SELECT id FROM project_facts WHERE project_id=?)')->execute([$pid]);
    $pdo->prepare('DELETE FROM project_facts WHERE project_id=?')->execute([$pid]);
    $facts = $arrayField($f, 'facts', $where) ?? [];
    if ($facts !== []) {
        $insF = $pdo->prepare('INSERT INTO project_facts (project_id, value, sort) VALUES (?,?,?)');
        $insFt = $pdo->prepare('INSERT INTO project_fact_translations (fact_id, locale, label) VALUES (?,?,?)');
        foreach ($facts as $i => $fact) {
            $fWhere = $where . ' facts.' . $i;
            if (!is_array($fact)) {
                throw new UnexpectedValueException(sprintf('%s must be an object, %s given.', $fWhere, get_debug_type($fact)));
            }
            $insF->execute([$pid, $stringField($fact, 'value', $fWhere), $i]);
            $fid = $fetchId("SELECT id FROM project_facts WHERE project_id=$pid ORDER BY id DESC LIMIT 1");
            if ($fid === null) {
                throw new UnexpectedValueException($fWhere . ': the fact just inserted cannot be read back.');
            }
            $labels = $arrayField($fact, 'labels', $fWhere) ?? [];
            foreach ($locales as $loc) {
                $label = $stringField($labels, $loc, $fWhere . ' labels');
                if (!empty($label)) {
                    $insFt->execute([$fid, $loc, $label]);
                }
            }
        }
    }

    // A year is only filled in, never overwritten; an integer year is accepted as the string it spells.
    $year = $f['year'] ?? null;
    if (is_int($year)) {
        $year = (string) $year;
    }
    if ($year !== null && !is_string($year)) {
        throw new UnexpectedValueException(sprintf('%s: "year" must be a string or an integer, %s given.', $where, get_debug_type($year)));
    }
    if (!empty($year) && preg_match('/\d{4}/', $year, $m)) {
        $pdo->prepare('UPDATE projects SET year=? WHERE id=? AND year IS NULL')->execute([(int) $m[0], $pid]);
    }

    // An explicit role overrides; the kind-based default only fills an empty one.
    $explicitRole = $stringField($f, 'role', $where);
    if (!empty($explicitRole)) {
        $pdo->prepare('UPDATE projects SET role=? WHERE id=?')->execute([$explicitRole, $pid]);
    } else {
        $role = ($stringField($f, 'kind', $where) ?? 'event') === 'freelance' ? 'Indépendant' : 'Graphiste / Web designer';
        $pdo->prepare("UPDATE projects SET role=? WHERE id=? AND (role IS NULL OR role='')")->execute([$role, $pid]);
    }

    $engagementType = $stringField($f, 'engagement_type', $where);
    if (!empty($engagementType)) {
        $pdo->prepare('UPDATE projects SET engagement_type=? WHERE id=?')->execute([$engagementType, $pid]);
    }
    $url = $stringField($f, 'url', $where);
    if (!empty($url)) {
        $pdo->prepare('UPDATE projects SET url=? WHERE id=?')->execute([$url, $pid]);
    }

    $status = $stringField($f, 'status', $where);
    $status = !empty($status) ? $status : 'published';
    $pdo->prepare('UPDATE projects SET status=?, updated_at=now() WHERE id=?')->execute([$status, $pid]);
    $applied++;
}

// Idempotent normalizations, so any database reaches the same state in one run: the intermediary's legal name.
$pdo->exec("UPDATE projects SET engagement_type='YnnovaSport.be' WHERE engagement_type='YnnovaSport'");
// Live URLs of projects whose site is still online, set only when empty.
$liveUrls = [
    'eislek-gravel-luxembourg' => 'https://www.eislekgravelluxembourg.com/',
    'humundi-race' => 'https://www.humundi-race.be/',
    'les-boucles-ardennaises' => 'https://www.lesboucles.be/',
    'liege-virtual-week' => 'https://liege.virtualweeks.com/',
    'thares-team-trail' => 'https://www.latharee-trail.be/',
    'velomediane' => 'https://www.velomediane.com/',
    'visit-ardenne' => 'https://www.visitardenne.com/',
    'zeebroek-race' => 'https://www.wanterlaf.lu/',
    'esn-water-polo' => 'https://www.esn-seraing.be/water-polo',
    'castle-trail' => 'https://www.sportevents.eu/castle-trail-la-hulpe/',
];
$setUrl = $pdo->prepare("UPDATE projects SET url=? WHERE slug=? AND (url IS NULL OR url='')");
foreach ($liveUrls as $slug => $u) {
    $setUrl->execute([$u, $slug]);
}

echo "applied={$applied} missing=" . (implode(',', $missing) ?: '(none)') . "\n";
