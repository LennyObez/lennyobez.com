<?php

declare(strict_types=1);

use Pulsar\Database\ConnectionInterface;
use Pulsar\Database\Migration\MigrationInterface;

/**
 * @deploy-safe: the site never writes projects at runtime (content changes only through deployments), and up()
 *     repairs the existing rows before adding the constraint, so no write of the previous release can violate it.
 *
 * Foreign key on projects.client_id, so a project can never point at a deleted client. ON DELETE SET NULL rather
 * than RESTRICT: retiring a client must not be blocked, and the card then visibly falls back to no image.
 */
return new class implements MigrationInterface {
    public function up(ConnectionInterface $connection): void
    {
        // Re-link by slug where the client still exists under a new id.
        $connection->execute(
            "UPDATE projects p SET client_id = c.id
             FROM clients c
             WHERE c.slug = regexp_replace(p.slug, '^site-', '')
               AND p.client_id IS NOT NULL
               AND NOT EXISTS (SELECT 1 FROM clients x WHERE x.id = p.client_id)"
        );

        // Whatever is still dangling has no client at all.
        $connection->execute(
            'UPDATE projects p SET client_id = NULL
             WHERE p.client_id IS NOT NULL
               AND NOT EXISTS (SELECT 1 FROM clients x WHERE x.id = p.client_id)'
        );

        $connection->execute(
            'ALTER TABLE projects
             ADD CONSTRAINT fk_projects_client_id
             FOREIGN KEY (client_id) REFERENCES clients (id) ON DELETE SET NULL'
        );
    }

    public function down(ConnectionInterface $connection): void
    {
        $connection->execute('ALTER TABLE projects DROP CONSTRAINT IF EXISTS fk_projects_client_id');
    }
};
