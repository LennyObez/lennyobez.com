# lennyobez.com

Source code of [lennyobez.com](https://lennyobez.com), the personal website of Lenny Obez: web developer,
photographer and explorer, in English, French, Dutch and German. It runs on the
[Pulsar Framework](https://github.com/LennyObez/pulsar-framework) and serves as its reference application.

## Stack

- PHP 8.5 in strict mode on the Pulsar Framework (routing, templates, i18n, cache, mail, security)
- PostgreSQL 14 or later, with per-locale translation tables
- `.pulse.php` templates, vanilla JavaScript modules, CSS built from design tokens (no front-end framework)
- Quality gates: PHPStan at level max, PHPUnit, Psalm taint analysis, built-asset consistency check
- Releases: a GitHub release builds a reproducible, signed archive that the server verifies before deploying

## Layout

```
app/          Controllers, domain entities, repositories, content cache and form security
config/       Framework configuration (security headers, i18n, cache, mail, data retention)
database/     Migrations, seeders and the content import (see database/DESIGN.md)
resources/    Templates (views/) and translation catalogs for en, fr, nl and de (lang/)
public/       Web root: front controller, built CSS/JS, images and documents (media in Git LFS)
routes/       Route definitions
tests/        PHPUnit suite
scripts/      Release build
```

## Running it locally

Requirements: PHP 8.5 with ctype, curl, intl, mbstring, pdo_pgsql and sodium; PostgreSQL 14 or later; Composer;
Node.js 24; Git LFS.

```sh
git lfs install && git lfs pull
composer install
npm ci
cp .env.example .env              # then fill in the database settings and APP_KEY (see the comment there)
php vendor/bin/pulsar key:generate --write
php vendor/bin/pulsar migrate:run
composer seed
npm run build
php -S 127.0.0.1:8000 -t public router.php
```

## Checks

```sh
vendor/bin/phpstan analyse -c phpstan.neon.dist
vendor/bin/phpunit
vendor/bin/psalm -c psalm.xml.dist --taint-analysis
node build-css.mjs --purge && git diff --exit-code -- public/assets
node --test 'tests/build/*.test.mjs'
```

CI runs the same checks on every push to `main` and on every pull request.

## Languages

English is served without a prefix; French, Dutch and German live under `/fr`, `/nl` and `/de`. Every page,
message and e-mail sent to a visitor exists in all four languages; the internal notification of a new enquiry,
sent to the site owner, is in French only.

## Contributing and security

Bug reports and suggestions are welcome: see [CONTRIBUTING.md](.github/CONTRIBUTING.md). Report vulnerabilities
privately as described in [SECURITY.md](.github/SECURITY.md).

## Licence

The code is released under the [MIT licence](LICENSE). The content (texts, photographs, documents, logos and
brand) is not: it remains all rights reserved, as detailed in [LICENSE-CONTENT.md](LICENSE-CONTENT.md).
