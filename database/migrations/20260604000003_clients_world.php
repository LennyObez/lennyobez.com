<?php

declare(strict_types=1);

use Pulsar\Database\ConnectionInterface;
use Pulsar\Database\Migration\MigrationInterface;
use Pulsar\Database\Schema\Blueprint;
use Pulsar\Database\Schema\SchemaBuilder;

/**
 * Client world and featured flag. World is nullable so existing rows stay valid; the application reads NULL as
 * 'development'.
 */
return new class implements MigrationInterface {
    public function up(ConnectionInterface $connection): void
    {
        $s = SchemaBuilder::for($connection);

        $s->table('clients', function (Blueprint $t): void {
            $t->string('world')->nullable();
            $t->boolean('is_featured')->default(false);
            $t->index('world');
        });
    }

    public function down(ConnectionInterface $connection): void
    {
        $s = SchemaBuilder::for($connection);
        $s->dropColumn('clients', 'world');
        $s->dropColumn('clients', 'is_featured');
    }
};
