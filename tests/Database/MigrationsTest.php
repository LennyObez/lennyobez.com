<?php

declare(strict_types=1);

namespace App\Tests\Database;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Migrations run while the previous release still serves traffic, so up() must not break it: nothing dropped, renamed
 * or retyped, no NOT NULL without a default, no deleted rows, no constraint old code could violate. An exception
 * carries `@deploy-safe: <why the previous release is unaffected>`, which code review must confirm.
 */
final class MigrationsTest extends TestCase
{
    /** @var array<string, string> */
    private const array BREAKING = [
        'drop' => '/\bDROP\b/i',
        'rename' => '/\bRENAME\b/i',
        'type change' => '/\bALTER\s+(COLUMN\s+)?\S+\s+(SET\s+DATA\s+)?TYPE\b/i',
        'set not null' => '/\bSET\s+NOT\s+NULL\b/i',
        'not null without default' => '/\bADD\s+(COLUMN\s+)?(?:(?!DEFAULT)[^,;\'"])*\bNOT\s+NULL\b(?:(?!DEFAULT)[^,;\'"])*(?=[,;\'"])/i',
        'delete' => '/\bDELETE\s+FROM\b/i',
        'truncate' => '/\bTRUNCATE\b/i',
        // On an existing table; ->unique() inside ->create() only constrains a table that did not exist before.
        'unique' => '/\bCREATE\s+UNIQUE\s+INDEX\b|\bADD\s+UNIQUE\b/i',
        'constraint' => '/\bADD\s+CONSTRAINT\b/i',
        'schema builder' => '/->(drop\w*|rename\w*|change)\s*\(/i',
    ];

    /** @return iterable<string, array{string}> */
    public static function migrations(): iterable
    {
        foreach (glob(dirname(__DIR__, 2) . '/database/migrations/*.php') ?: [] as $file) {
            yield basename($file) => [$file];
        }
    }

    #[DataProvider('migrations')]
    public function testUpKeepsThePreviousReleaseWorking(string $file): void
    {
        $source = (string) file_get_contents($file);
        // Only up() runs during a deployment; down() may undo what up() added.
        $up = preg_match('/function\s+up\s*\(.*?(?=function\s+down\s*\(|\z)/s', $source, $m) === 1 ? $m[0] : $source;
        $hits = array_keys(array_filter(self::BREAKING, static fn (string $rx): bool => preg_match($rx, $up) === 1));

        if ($hits !== [] && preg_match('/@deploy-safe:\s*\S.{20,}/', $source) === 1) {
            $this->addToAssertionCount(1); // reviewed exception, justified in the file

            return;
        }
        self::assertSame([], $hits, basename($file) . ' has a change the previous release may not survive');
    }

    /** The patterns themselves must keep catching what they exist for. */
    public function testThePatternsCatchBreakingChanges(): void
    {
        $breaking = [
            'ALTER TABLE t DROP c', 'ALTER TABLE t DROP COLUMN c', 'DROP INDEX i', 'ALTER TABLE t RENAME c TO d',
            'ALTER TABLE t ALTER c TYPE bigint', 'ALTER TABLE t ALTER COLUMN c SET NOT NULL',
            "ALTER TABLE t ADD COLUMN c text NOT NULL'", 'DELETE FROM t', 'TRUNCATE t', 'CREATE UNIQUE INDEX u ON t (c)',
            'ALTER TABLE t ADD CONSTRAINT f FOREIGN KEY (c) REFERENCES p (id)', '$schema->dropColumn("c")',
        ];
        foreach ($breaking as $sql) {
            self::assertTrue($this->isBreaking($sql), "not caught: $sql");
        }
        foreach (["ALTER TABLE t ADD COLUMN c text'", "ALTER TABLE t ADD COLUMN c text NOT NULL DEFAULT 'x''", 'CREATE TABLE t (id int)', 'CREATE INDEX i ON t (c)'] as $sql) {
            self::assertFalse($this->isBreaking($sql), "wrongly caught: $sql");
        }
    }

    private function isBreaking(string $sql): bool
    {
        foreach (self::BREAKING as $rx) {
            if (preg_match($rx, $sql) === 1) {
                return true;
            }
        }

        return false;
    }
}
