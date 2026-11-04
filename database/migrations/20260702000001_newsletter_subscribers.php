<?php

declare(strict_types=1);

use Pulsar\Database\ConnectionInterface;
use Pulsar\Database\Migration\MigrationInterface;
use Pulsar\Database\Schema\Blueprint;
use Pulsar\Database\Schema\SchemaBuilder;

/**
 * Strict double opt-in (GDPR): nothing is sent until the confirm link fills `confirmed_at`. `token` is the
 * capability behind both confirm and unsubscribe links, and unsubscribing deletes the row, so nothing is retained.
 */
return new class implements MigrationInterface {
    public function up(ConnectionInterface $connection): void
    {
        $s = SchemaBuilder::for($connection);

        $s->create('newsletter_subscribers', function (Blueprint $t): void {
            $t->id();
            $t->string('email')->unique();
            $t->string('locale', 5)->default('en');
            $t->string('token', 64)->unique();
            $t->timestamp('confirmed_at')->nullable();
            $t->timestamp('created_at')->nullable();
        });
    }

    public function down(ConnectionInterface $connection): void
    {
        SchemaBuilder::for($connection)->dropIfExists('newsletter_subscribers');
    }
};
