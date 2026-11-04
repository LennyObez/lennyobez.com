# Database design

Relational schema for the content the pages render, plus a few runtime tables. Each collection is a typed
domain entity. Translatable text lives in per-locale `*_translations` tables (one row per locale), not JSON,
mirroring the site's EN/FR/NL/DE model with a per-column fallback to English.

PostgreSQL 14 or later, driver `pgsql`, schema `public`. The schema is built by the framework migration system:
`database/migrations/*.php`, anonymous `MigrationInterface` classes using the `Blueprint` schema builder, plus raw
SQL where the builder has no equivalent.

## Conventions

- Primary keys: `id` is a `bigserial`. Public entities are addressed by a unique `slug`.
- Enums: the builder compiles `enum(...)` to `varchar` with a `CHECK` constraint on PostgreSQL.
- `status` is `draft | published`, default `published`; reads keep `published` rows only, ordered by `sort`
  then `id` (articles by `published_at` first).
- `*_translations`: `id`, the parent FK (`on delete cascade`), `locale` string(5), the translatable columns,
  `unique(parent_id, locale)`.
- Literals that never change per locale (brand, client and tech names, EXIF, URLs, numbers, coordinates, image
  paths) live on the base table.
- Pivots (`project_technology`, `project_related`) have no `id`; a unique index on the pair keeps rows distinct.

## Foreign keys

| Column | References | On delete |
|---|---|---|
| every `*_translations` parent column | its base table | cascade |
| `project_technology.project_id`, `.technology_id` | `projects`, `technologies` | cascade |
| `project_related.project_id`, `.related_project_id` | `projects` | cascade |
| `project_screenshots.project_id`, `project_facts.project_id`, `project_press.project_id` | `projects` | cascade |
| `photos.gallery_id` | `galleries` | cascade |
| `projects.client_id` | `clients` | set null |
| `clients.intermediary_id` | `intermediaries` | restrict |

`articles.project_id`, `articles.series_id` and `galleries.client_id` are indexed, nullable references with no
foreign-key constraint.

## Content tables

### Clients and intermediaries

- `clients(id, slug unique, name, short_name?, logo_image?, world? indexed, is_featured=false, country string(2)='BE',
  enterprise_number?, intermediary_id?, engagement_role?, engagement_start date?, engagement_end date?, status, sort,
  timestamps)`
- `client_translations(..., sector, summary text?)`
- `intermediaries(id, slug unique, name, enterprise_number?, role?, logo?, url?, sort, timestamps)`: the agency a
  client was served through.

### Projects

- `projects(id, slug unique, client_id?, world enum(development|photography|explore)='development' indexed, role?,
  year smallint?, url?, repo_url?, image?, image_alt?, tags string?, engagement_type?, engagement_role?,
  engagement_start date?, engagement_end date?, is_featured=false, status, sort, timestamps)`
- `project_translations(..., title, excerpt text?, body text?, meta_title?, meta_description?)`
- `technologies(id, slug unique, name)` and the pivot `project_technology(project_id, technology_id, sort)`
- `project_screenshots(id, project_id, image, sort)` and `project_screenshot_translations(..., alt)`
- `project_related(project_id, related_project_id, sort)`
- `project_facts(id, project_id, value, sort)` and `project_fact_translations(fact_id, ..., label)`: case-study
  figures.
- `project_press(id, project_id, title text, media text, url text, published_date string?, sort)`: press coverage,
  identical in every locale.

### Open source

- `oss_projects(id, slug unique, name, url?, language?, stars int?, is_featured=false, status, sort, timestamps)`
  and `oss_project_translations(..., description text?)`
- `oss_contributions(id, project_name, url?, type?, status, sort, timestamps)` and
  `oss_contribution_translations(..., description text?)`

### Explore

- `gear_items(id, category enum(camera|vehicle|safety|tech) indexed, name, image?, status, sort, timestamps)` and
  `gear_item_translations(..., description text?)`
- `locations(id, slug unique, type enum(urbex|climbing|airsoft|parkour), region?, url?, image?,
  latitude decimal(9,6)?, longitude decimal(9,6)?, status, sort, timestamps)` and
  `location_translations(..., name, description text?, image_alt?)`

### Photography

- `galleries(id, slug unique, category enum(portrait|corporate|automobile|events|product|drone|reportage),
  client_id? indexed, cover_image?, is_featured=false, status, sort, timestamps)` and
  `gallery_translations(..., title, subtitle?)`
- `photos(id, gallery_id, image, aspect_ratio?, exif?, category?, status, sort, timestamps)` and
  `photo_translations(..., title?, alt?)`

### Articles and series

- `articles(id, slug unique, world, category?, thumb_image?, thumb_alt?, read_minutes smallint?,
  published_at timestamp?, project_id? indexed, series_id? indexed, is_featured=false, status, sort, timestamps)`.
  `world` is checked against `development | photography | explore | general`.
- `article_translations(..., slug?, title, excerpt text?, body text?, meta_title?, meta_description?)`, with
  `unique(locale, slug)` where `slug` is set: a locale may carry its own URL slug.
- `series(id, slug unique, sort, timestamps)` and `series_translations(..., name)`

## Runtime tables

Written by the application, not by the content import.

- `appointments(id, name, email, type?, preferred_date date?, location?, brief text, locale string(5)='en',
  status enum(new|confirmed|declined)='new', ip_hash?, created_at?)`: photography booking enquiries.
- `newsletter_subscribers(id, email unique, locale string(5)='en', token string(64) unique, confirmed_at?,
  created_at?)`: double opt-in subscriptions.
- `status_history(service, day date, status, unique(service, day))`: one status per service and day, written and
  read by `StatusController` and the footer status composer.

## Repository layer

Interfaces in `App\Repository`: `ProjectRepositoryInterface`, `ArticleRepositoryInterface`,
`ClientRepositoryInterface`, `GalleryRepositoryInterface`, `OssRepositoryInterface`, `GearRepositoryInterface`,
`LocationRepositoryInterface`, `AppointmentRepositoryInterface`, `NewsletterRepositoryInterface`.

PostgreSQL implementations live in `App\Repository\Pg\Pg*Repository` and take a `ConnectionManagerInterface` by
constructor injection. `routes/web.php` binds them; projects and articles are wrapped in the
`App\Repository\Cached` decorators. Read methods take a `string $locale`, left-join the requested locale and English
translation rows and `COALESCE` each column, then return readonly DTOs from `App\Domain` (lists as `list<Dto>`, a
single lookup as `?Dto`). The appointment repository is write-only; the newsletter repository stores, confirms and
removes subscriptions by token.

## Migrations and seed

- `php vendor/bin/pulsar migrate:run` applies the migrations in timestamp order.
- `composer seed` loads `database/import/content.sql`, then runs the content seeders in `database/seeders`; it
  writes no runtime table. `composer seed -- --all` also backfills `status_history`. Seed real content only.
