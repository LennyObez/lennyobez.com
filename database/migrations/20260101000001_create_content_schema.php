<?php

declare(strict_types=1);

use Pulsar\Database\ConnectionInterface;
use Pulsar\Database\Migration\MigrationInterface;
use Pulsar\Database\Schema\Blueprint;
use Pulsar\Database\Schema\SchemaBuilder;
use Pulsar\Database\Schema\SchemaReferentialAction;

/**
 * Typed content entities: text lives in per-locale *_translations tables (unique on parent and locale) rather than
 * JSON, so each locale falls back to the default one cleanly. Fixed category sets are enums. See database/DESIGN.md.
 */
return new class implements MigrationInterface {
    public function up(ConnectionInterface $connection): void
    {
        $s = SchemaBuilder::for($connection);
        $C = SchemaReferentialAction::Cascade;

        // --- helper-free, explicit tables (parents before children) ---

        $s->create('technologies', function (Blueprint $t): void {
            $t->id();
            $t->string('slug')->unique();
            $t->string('name');
        });

        $s->create('clients', function (Blueprint $t): void {
            $t->id();
            $t->string('slug')->unique();
            $t->string('name');
            $t->string('logo_image')->nullable();
            $t->enum('status', ['draft', 'published'])->default('published');
            $t->integer('sort')->default(0);
            $t->timestamps();
        });
        $s->create('client_translations', function (Blueprint $t) use ($C): void {
            $t->id();
            $t->foreignId('client_id')->references('id')->on('clients')->onDelete($C);
            $t->string('locale', 5);
            $t->string('sector');
            $t->unique(['client_id', 'locale']);
        });

        $s->create('projects', function (Blueprint $t): void {
            $t->id();
            $t->string('slug')->unique();
            $t->bigInteger('client_id')->nullable();
            $t->string('role')->nullable();
            $t->smallInteger('year')->nullable();
            $t->string('url')->nullable();
            $t->string('repo_url')->nullable();
            $t->string('image')->nullable();
            $t->string('image_alt')->nullable();
            $t->boolean('is_featured')->default(false);
            $t->enum('status', ['draft', 'published'])->default('published');
            $t->integer('sort')->default(0);
            $t->timestamps();
            $t->index('client_id');
        });
        $s->create('project_translations', function (Blueprint $t) use ($C): void {
            $t->id();
            $t->foreignId('project_id')->references('id')->on('projects')->onDelete($C);
            $t->string('locale', 5);
            $t->string('title');
            $t->text('excerpt')->nullable();
            $t->text('body')->nullable();
            $t->string('meta_title')->nullable();
            $t->string('meta_description')->nullable();
            $t->unique(['project_id', 'locale']);
        });
        $s->create('project_technology', function (Blueprint $t) use ($C): void {
            $t->foreignId('project_id')->references('id')->on('projects')->onDelete($C);
            $t->foreignId('technology_id')->references('id')->on('technologies')->onDelete($C);
            $t->integer('sort')->default(0);
            $t->unique(['project_id', 'technology_id']);
        });
        $s->create('project_screenshots', function (Blueprint $t) use ($C): void {
            $t->id();
            $t->foreignId('project_id')->references('id')->on('projects')->onDelete($C);
            $t->string('image');
            $t->integer('sort')->default(0);
        });
        $s->create('project_screenshot_translations', function (Blueprint $t) use ($C): void {
            $t->id();
            $t->foreignId('project_screenshot_id')->references('id')->on('project_screenshots')->onDelete($C);
            $t->string('locale', 5);
            $t->string('alt');
            $t->unique(['project_screenshot_id', 'locale']);
        });
        $s->create('project_related', function (Blueprint $t) use ($C): void {
            $t->foreignId('project_id')->references('id')->on('projects')->onDelete($C);
            $t->foreignId('related_project_id')->references('id')->on('projects')->onDelete($C);
            $t->integer('sort')->default(0);
            $t->unique(['project_id', 'related_project_id']);
        });

        $s->create('oss_projects', function (Blueprint $t): void {
            $t->id();
            $t->string('slug')->unique();
            $t->string('name');
            $t->string('url')->nullable();
            $t->string('language')->nullable();
            $t->integer('stars')->nullable();
            $t->boolean('is_featured')->default(false);
            $t->enum('status', ['draft', 'published'])->default('published');
            $t->integer('sort')->default(0);
            $t->timestamps();
        });
        $s->create('oss_project_translations', function (Blueprint $t) use ($C): void {
            $t->id();
            $t->foreignId('oss_project_id')->references('id')->on('oss_projects')->onDelete($C);
            $t->string('locale', 5);
            $t->text('description')->nullable();
            $t->unique(['oss_project_id', 'locale']);
        });

        $s->create('oss_contributions', function (Blueprint $t): void {
            $t->id();
            $t->string('project_name');
            $t->string('url')->nullable();
            $t->string('type')->nullable();
            $t->enum('status', ['draft', 'published'])->default('published');
            $t->integer('sort')->default(0);
            $t->timestamps();
        });
        $s->create('oss_contribution_translations', function (Blueprint $t) use ($C): void {
            $t->id();
            $t->foreignId('oss_contribution_id')->references('id')->on('oss_contributions')->onDelete($C);
            $t->string('locale', 5);
            $t->text('description')->nullable();
            $t->unique(['oss_contribution_id', 'locale']);
        });

        $s->create('gear_items', function (Blueprint $t): void {
            $t->id();
            $t->enum('category', ['camera', 'vehicle', 'safety', 'tech']);
            $t->string('name');
            $t->string('image')->nullable();
            $t->enum('status', ['draft', 'published'])->default('published');
            $t->integer('sort')->default(0);
            $t->timestamps();
            $t->index('category');
        });
        $s->create('gear_item_translations', function (Blueprint $t) use ($C): void {
            $t->id();
            $t->foreignId('gear_item_id')->references('id')->on('gear_items')->onDelete($C);
            $t->string('locale', 5);
            $t->text('description')->nullable();
            $t->unique(['gear_item_id', 'locale']);
        });

        $s->create('locations', function (Blueprint $t): void {
            $t->id();
            $t->string('slug')->unique();
            $t->enum('type', ['urbex', 'climbing', 'airsoft', 'parkour']);
            $t->string('region')->nullable();
            $t->string('url')->nullable();
            $t->string('image')->nullable();
            $t->decimal('latitude', 9, 6)->nullable();
            $t->decimal('longitude', 9, 6)->nullable();
            $t->enum('status', ['draft', 'published'])->default('published');
            $t->integer('sort')->default(0);
            $t->timestamps();
        });
        $s->create('location_translations', function (Blueprint $t) use ($C): void {
            $t->id();
            $t->foreignId('location_id')->references('id')->on('locations')->onDelete($C);
            $t->string('locale', 5);
            $t->string('name');
            $t->text('description')->nullable();
            $t->string('image_alt')->nullable();
            $t->unique(['location_id', 'locale']);
        });

        $s->create('galleries', function (Blueprint $t): void {
            $t->id();
            $t->string('slug')->unique();
            $t->enum('category', ['portrait', 'corporate', 'automobile', 'events', 'product', 'drone', 'reportage']);
            $t->string('cover_image')->nullable();
            $t->boolean('is_featured')->default(false);
            $t->enum('status', ['draft', 'published'])->default('published');
            $t->integer('sort')->default(0);
            $t->timestamps();
        });
        $s->create('gallery_translations', function (Blueprint $t) use ($C): void {
            $t->id();
            $t->foreignId('gallery_id')->references('id')->on('galleries')->onDelete($C);
            $t->string('locale', 5);
            $t->string('title');
            $t->string('subtitle')->nullable();
            $t->unique(['gallery_id', 'locale']);
        });
        $s->create('photos', function (Blueprint $t) use ($C): void {
            $t->id();
            $t->foreignId('gallery_id')->references('id')->on('galleries')->onDelete($C);
            $t->string('image');
            $t->string('aspect_ratio')->nullable();
            $t->string('exif')->nullable();
            $t->string('category')->nullable();
            $t->enum('status', ['draft', 'published'])->default('published');
            $t->integer('sort')->default(0);
            $t->timestamps();
        });
        $s->create('photo_translations', function (Blueprint $t) use ($C): void {
            $t->id();
            $t->foreignId('photo_id')->references('id')->on('photos')->onDelete($C);
            $t->string('locale', 5);
            $t->string('title')->nullable();
            $t->string('alt')->nullable();
            $t->unique(['photo_id', 'locale']);
        });

        $s->create('articles', function (Blueprint $t): void {
            $t->id();
            $t->string('slug')->unique();
            $t->enum('world', ['development', 'photography', 'explore']);
            $t->string('category')->nullable();
            $t->string('thumb_image')->nullable();
            $t->string('thumb_alt')->nullable();
            $t->smallInteger('read_minutes')->nullable();
            $t->timestamp('published_at')->nullable();
            $t->boolean('is_featured')->default(false);
            $t->enum('status', ['draft', 'published'])->default('published');
            $t->integer('sort')->default(0);
            $t->timestamps();
            $t->index('world');
        });
        $s->create('article_translations', function (Blueprint $t) use ($C): void {
            $t->id();
            $t->foreignId('article_id')->references('id')->on('articles')->onDelete($C);
            $t->string('locale', 5);
            $t->string('title');
            $t->text('excerpt')->nullable();
            $t->text('body')->nullable();
            $t->string('meta_title')->nullable();
            $t->string('meta_description')->nullable();
            $t->unique(['article_id', 'locale']);
        });

        $s->create('appointments', function (Blueprint $t): void {
            $t->id();
            $t->string('name');
            $t->string('email');
            $t->string('type')->nullable();
            $t->date('preferred_date')->nullable();
            $t->string('location')->nullable();
            $t->text('brief');
            $t->string('locale', 5)->default('en');
            $t->enum('status', ['new', 'confirmed', 'declined'])->default('new');
            $t->string('ip_hash')->nullable();
            $t->timestamp('created_at')->nullable();
        });
    }

    public function down(ConnectionInterface $connection): void
    {
        $s = SchemaBuilder::for($connection);
        foreach ([
            'appointments',
            'article_translations', 'articles',
            'photo_translations', 'photos', 'gallery_translations', 'galleries',
            'location_translations', 'locations',
            'gear_item_translations', 'gear_items',
            'oss_contribution_translations', 'oss_contributions',
            'oss_project_translations', 'oss_projects',
            'project_related', 'project_screenshot_translations', 'project_screenshots',
            'project_technology', 'project_translations', 'projects',
            'client_translations', 'clients',
            'technologies',
        ] as $table) {
            $s->dropIfExists($table);
        }
    }
};
