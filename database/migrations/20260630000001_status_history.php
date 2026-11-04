<?php

declare(strict_types=1);

use Pulsar\Database\ConnectionInterface;
use Pulsar\Database\Migration\MigrationInterface;
use Pulsar\Database\Schema\Blueprint;
use Pulsar\Database\Schema\SchemaBuilder;

/**
 * Uptime history for /status in a durable table, so clearing the cache on deploy never erases it: one row per
 * service and day holding the worst status observed, upserted on that unique key.
 */
return new class implements MigrationInterface {
    public function up(ConnectionInterface $connection): void
    {
        $s = SchemaBuilder::for($connection);

        $s->create('status_history', function (Blueprint $t): void {
            $t->string('service');
            $t->date('day');
            $t->string('status');
            $t->unique(['service', 'day']);
        });
    }

    public function down(ConnectionInterface $connection): void
    {
        SchemaBuilder::for($connection)->drop('status_history');
    }
};
