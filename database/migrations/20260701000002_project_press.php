<?php

declare(strict_types=1);

use Pulsar\Database\ConnectionInterface;
use Pulsar\Database\Migration\MigrationInterface;
use Pulsar\Database\Schema\Blueprint;
use Pulsar\Database\Schema\SchemaBuilder;
use Pulsar\Database\Schema\SchemaReferentialAction;

/**
 * Press links per project, identical across locales. The published date is the raw source string because it may be
 * empty, partial ('YYYY-MM') or full ('YYYY-MM-DD').
 */
return new class implements MigrationInterface {
    public function up(ConnectionInterface $connection): void
    {
        $s = SchemaBuilder::for($connection);
        $C = SchemaReferentialAction::Cascade;

        $s->create('project_press', function (Blueprint $t) use ($C): void {
            $t->id();
            $t->foreignId('project_id')->references('id')->on('projects')->onDelete($C);
            $t->text('title');
            $t->text('media');
            $t->text('url');
            $t->string('published_date')->nullable();
            $t->integer('sort')->default(0);
        });
    }

    public function down(ConnectionInterface $connection): void
    {
        $s = SchemaBuilder::for($connection);
        $s->dropIfExists('project_press');
    }
};
