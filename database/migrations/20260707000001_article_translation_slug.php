<?php

declare(strict_types=1);

use Pulsar\Database\ConnectionInterface;
use Pulsar\Database\Migration\MigrationInterface;

/**
 * @deploy-safe: the unique index covers the slug column this migration adds; the previous release never writes it,
 *     and NULL values (its rows) do not collide in a PostgreSQL unique index.
 *
 * Each translation may carry its own slug so the article URL is fully localized; NULL falls back to articles.slug.
 * Uniqueness is per locale, and the partial index ignores the NULL fallbacks.
 */
return new class implements MigrationInterface {
    public function up(ConnectionInterface $connection): void
    {
        $connection->execute('ALTER TABLE article_translations ADD COLUMN IF NOT EXISTS slug VARCHAR(255)');
        $connection->execute(
            'CREATE UNIQUE INDEX IF NOT EXISTS article_translations_locale_slug_unique '
            . 'ON article_translations (locale, slug) WHERE slug IS NOT NULL'
        );
    }

    public function down(ConnectionInterface $connection): void
    {
        $connection->execute('DROP INDEX IF EXISTS article_translations_locale_slug_unique');
        $connection->execute('ALTER TABLE article_translations DROP COLUMN IF EXISTS slug');
    }
};
