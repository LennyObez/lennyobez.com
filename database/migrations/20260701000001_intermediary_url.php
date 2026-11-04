<?php

declare(strict_types=1);

use Pulsar\Database\ConnectionInterface;
use Pulsar\Database\Migration\MigrationInterface;
use Pulsar\Database\Schema\Blueprint;
use Pulsar\Database\Schema\SchemaBuilder;

/**
 * Optional intermediary website: the "carried out via" badge links to it, or to the /clients listing when empty.
 */
return new class implements MigrationInterface {
    public function up(ConnectionInterface $connection): void
    {
        $s = SchemaBuilder::for($connection);
        $s->table('intermediaries', function (Blueprint $t): void {
            $t->string('url')->nullable();
        });
    }

    public function down(ConnectionInterface $connection): void
    {
        $s = SchemaBuilder::for($connection);
        $s->dropColumn('intermediaries', 'url');
    }
};
