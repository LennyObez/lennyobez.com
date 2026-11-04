<?php

declare(strict_types=1);

use Pulsar\Database\ConnectionInterface;
use Pulsar\Database\Migration\MigrationInterface;
use Pulsar\Database\Schema\Blueprint;
use Pulsar\Database\Schema\SchemaBuilder;
use Pulsar\Database\Schema\SchemaReferentialAction;

/**
 * Case-study band (engagement, role, dates) and key/value facts. Fact labels are translatable, while fact values
 * stay literal because they are figures ("4,500", "63/133"). See database/DESIGN.md.
 */
return new class implements MigrationInterface {
    public function up(ConnectionInterface $connection): void
    {
        $s = SchemaBuilder::for($connection);
        $C = SchemaReferentialAction::Cascade;

        $s->table('projects', function (Blueprint $t): void {
            $t->string('engagement_type')->nullable();
            $t->string('engagement_role')->nullable();
            $t->date('engagement_start')->nullable();
            $t->date('engagement_end')->nullable();
        });

        $s->table('clients', function (Blueprint $t): void {
            $t->string('short_name')->nullable();
        });

        $s->create('project_facts', function (Blueprint $t) use ($C): void {
            $t->id();
            $t->foreignId('project_id')->references('id')->on('projects')->onDelete($C);
            $t->string('value');
            $t->integer('sort')->default(0);
        });
        $s->create('project_fact_translations', function (Blueprint $t) use ($C): void {
            $t->id();
            $t->foreignId('fact_id')->references('id')->on('project_facts')->onDelete($C);
            $t->string('locale', 5);
            $t->string('label');
            $t->unique(['fact_id', 'locale']);
        });
    }

    public function down(ConnectionInterface $connection): void
    {
        $s = SchemaBuilder::for($connection);
        $s->dropIfExists('project_fact_translations');
        $s->dropIfExists('project_facts');
        $s->dropColumn('clients', 'short_name');
        $s->dropColumn('projects', 'engagement_type');
        $s->dropColumn('projects', 'engagement_role');
        $s->dropColumn('projects', 'engagement_start');
        $s->dropColumn('projects', 'engagement_end');
    }
};
