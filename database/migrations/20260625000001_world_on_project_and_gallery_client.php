<?php

declare(strict_types=1);

use Pulsar\Database\ConnectionInterface;
use Pulsar\Database\Migration\MigrationInterface;
use Pulsar\Database\Schema\Blueprint;
use Pulsar\Database\Schema\SchemaBuilder;

/**
 * The world belongs to the project rather than the client, so one client can have work in several worlds. Galleries
 * gain an optional client link, following the projects.client_id convention. See database/DESIGN.md.
 */
return new class implements MigrationInterface {
    public function up(ConnectionInterface $connection): void
    {
        $s = SchemaBuilder::for($connection);

        $s->table('projects', function (Blueprint $t): void {
            $t->enum('world', ['development', 'photography', 'explore'])->default('development');
            $t->index('world');
        });

        // Existing rows backfill to 'development' via the column default; make it
        // explicit so the intent is recorded and any NULLs are normalised.
        $connection->execute("UPDATE projects SET world = 'development' WHERE world IS NULL");

        $s->table('galleries', function (Blueprint $t): void {
            $t->bigInteger('client_id')->nullable();
            $t->index('client_id');
        });
    }

    public function down(ConnectionInterface $connection): void
    {
        $s = SchemaBuilder::for($connection);
        $s->dropColumn('galleries', 'client_id');
        $s->dropColumn('projects', 'world');
    }
};
