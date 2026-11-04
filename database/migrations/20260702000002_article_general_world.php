<?php

declare(strict_types=1);

use Pulsar\Database\ConnectionInterface;
use Pulsar\Database\Migration\MigrationInterface;

/**
 * @deploy-safe: the CHECK constraint is replaced by a wider one (a value is added, none removed), so every row the
 *     previous release can write still satisfies it.
 *
 * Adds 'general' to articles.world for personal posts outside any world. Raw ALTER because the value set is a CHECK
 * constraint, not a native enum type.
 */
return new class implements MigrationInterface {
    public function up(ConnectionInterface $connection): void
    {
        $connection->execute('ALTER TABLE articles DROP CONSTRAINT IF EXISTS articles_world_check');
        $connection->execute(
            "ALTER TABLE articles ADD CONSTRAINT articles_world_check "
            . "CHECK (world IN ('development', 'photography', 'explore', 'general'))"
        );
    }

    public function down(ConnectionInterface $connection): void
    {
        $connection->execute('ALTER TABLE articles DROP CONSTRAINT IF EXISTS articles_world_check');
        $connection->execute(
            "ALTER TABLE articles ADD CONSTRAINT articles_world_check "
            . "CHECK (world IN ('development', 'photography', 'explore'))"
        );
    }
};
