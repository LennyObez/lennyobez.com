<?php

declare(strict_types=1);

use Pulsar\Database\ConnectionInterface;
use Pulsar\Database\Migration\MigrationInterface;
use Pulsar\Database\Schema\Blueprint;
use Pulsar\Database\Schema\SchemaBuilder;
use Pulsar\Database\Schema\SchemaReferentialAction;

/**
 * An article may reference a project and belong to a translatable series (the "links-to" chips). The references
 * follow the projects.client_id convention: indexed nullable bigint columns. See database/DESIGN.md.
 */
return new class implements MigrationInterface {
    public function up(ConnectionInterface $connection): void
    {
        $s = SchemaBuilder::for($connection);
        $C = SchemaReferentialAction::Cascade;

        $s->create('series', function (Blueprint $t): void {
            $t->id();
            $t->string('slug')->unique();
            $t->integer('sort')->default(0);
            $t->timestamps();
        });
        $s->create('series_translations', function (Blueprint $t) use ($C): void {
            $t->id();
            $t->foreignId('series_id')->references('id')->on('series')->onDelete($C);
            $t->string('locale', 5);
            $t->string('name');
            $t->unique(['series_id', 'locale']);
        });

        $s->table('articles', function (Blueprint $t): void {
            $t->bigInteger('project_id')->nullable();
            $t->bigInteger('series_id')->nullable();
            $t->index('project_id');
            $t->index('series_id');
        });
    }

    public function down(ConnectionInterface $connection): void
    {
        $s = SchemaBuilder::for($connection);
        $s->dropColumn('articles', 'project_id');
        $s->dropColumn('articles', 'series_id');
        $s->dropIfExists('series_translations');
        $s->dropIfExists('series');
    }
};
