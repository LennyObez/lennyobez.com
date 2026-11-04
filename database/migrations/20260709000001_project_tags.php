<?php

declare(strict_types=1);

use Pulsar\Database\ConnectionInterface;
use Pulsar\Database\Migration\MigrationInterface;

/**
 * Space-separated filter slugs for the case-studies index (read through data-tags). NULL means the card matches
 * only the "all" filter.
 */
return new class implements MigrationInterface {
    public function up(ConnectionInterface $connection): void
    {
        $connection->execute('ALTER TABLE projects ADD COLUMN IF NOT EXISTS tags VARCHAR(255)');
    }

    public function down(ConnectionInterface $connection): void
    {
        $connection->execute('ALTER TABLE projects DROP COLUMN IF EXISTS tags');
    }
};
