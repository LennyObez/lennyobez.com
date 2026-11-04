# Changelog

All notable changes to this project are documented in this file. The format is based on
[Keep a Changelog](https://keepachangelog.com/en/1.1.0/); releases are tagged `vYYYY.MM.DD`.

## [Unreleased]

### Added

- The complete site in English, French, Dutch and German: development, photography and exploration sections,
  blog, résumé, quote calculators, booking, contact and newsletter forms, status page, feeds and sitemaps.
- PostgreSQL schema with per-locale translation tables, migrations and the content import.
- Quality gates in CI: PHPStan at level max, PHPUnit, Psalm taint analysis, built-asset consistency and a guard
  that keeps every media file in Git LFS.
- Signed, reproducible release archives built by GitHub Actions.
- Per-form rate limiting, private caching of pages that carry a CSRF token, and a data retention policy.

### Changed

- Code released under the MIT licence; site content stays all rights reserved.
