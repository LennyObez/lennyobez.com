<?php

declare(strict_types=1);

use Pulsar\Database\ConnectionInterface;
use Pulsar\Database\Migration\MigrationInterface;
use Pulsar\Database\Schema\Blueprint;
use Pulsar\Database\Schema\SchemaBuilder;
use Pulsar\Database\Schema\SchemaReferentialAction;

/**
 * Client detail data. The intermediary the work went through is shared by many clients, so it has its own table;
 * its role is a slug translated in the view. Enterprise numbers keep the full registry identifier, prefix included.
 */
return new class implements MigrationInterface {
    public function up(ConnectionInterface $connection): void
    {
        $s = SchemaBuilder::for($connection);
        $R = SchemaReferentialAction::Restrict;

        $s->create('intermediaries', function (Blueprint $t): void {
            $t->id();
            $t->string('slug')->unique();
            $t->string('name');
            $t->string('enterprise_number')->nullable();
            $t->string('role')->nullable();
            $t->integer('sort')->default(0);
            $t->timestamps();
        });

        $s->table('clients', function (Blueprint $t) use ($R): void {
            $t->string('enterprise_number')->nullable();
            $t->foreignId('intermediary_id')->nullable()->references('id')->on('intermediaries')->onDelete($R);
            $t->string('engagement_role')->nullable();
            $t->date('engagement_start')->nullable();
            $t->date('engagement_end')->nullable();
        });

        $s->table('client_translations', function (Blueprint $t): void {
            $t->text('summary')->nullable();
        });
    }

    public function down(ConnectionInterface $connection): void
    {
        $s = SchemaBuilder::for($connection);

        $s->dropColumn('client_translations', 'summary');
        $s->dropColumn('clients', 'engagement_start');
        $s->dropColumn('clients', 'engagement_end');
        $s->dropColumn('clients', 'engagement_role');
        $s->dropColumn('clients', 'intermediary_id');
        $s->dropColumn('clients', 'enterprise_number');
        $s->dropIfExists('intermediaries');
    }
};
