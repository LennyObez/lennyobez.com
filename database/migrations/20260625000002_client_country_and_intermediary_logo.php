<?php

declare(strict_types=1);

use Pulsar\Database\ConnectionInterface;
use Pulsar\Database\Migration\MigrationInterface;
use Pulsar\Database\Schema\Blueprint;
use Pulsar\Database\Schema\SchemaBuilder;

/**
 * Client country (ISO 3166-1 alpha-2) for the flag on client cards, and an optional intermediary logo shown on the
 * client page instead of an abbreviation.
 */
return new class implements MigrationInterface {
    public function up(ConnectionInterface $connection): void
    {
        $s = SchemaBuilder::for($connection);
        $s->table('clients', function (Blueprint $t): void {
            $t->string('country', 2)->default('BE');
        });
        $s->table('intermediaries', function (Blueprint $t): void {
            $t->string('logo')->nullable();
        });
        $connection->execute("UPDATE clients SET country = 'BE' WHERE country IS NULL");
    }

    public function down(ConnectionInterface $connection): void
    {
        $s = SchemaBuilder::for($connection);
        $s->dropColumn('clients', 'country');
        $s->dropColumn('intermediaries', 'logo');
    }
};
