# Contributing

Thanks for your interest in lennyobez.com. This is a personal website, so changes to its content and design
stay with its author, but bug reports, suggestions and fixes to the code are welcome.

## How to contribute

- **Bugs**: open an issue with the bug report template.
- **Suggestions**: open an issue with the feature request template.
- **Fixes**: open a pull request against `main`; small, focused changes are easiest to review.
- **Security vulnerabilities**: never in a public issue; see [SECURITY.md](SECURITY.md).

Code contributions are accepted under the MIT licence of the repository. The site's content is not open for
reuse: see [LICENSE-CONTENT.md](../LICENSE-CONTENT.md).

## Before opening a pull request

Run the checks described in the [README](../README.md#checks); CI runs them too and must pass.

## Conventions

- PHP: `declare(strict_types=1);` in every file, full type declarations, `final` and `readonly` classes where
  possible, constructor injection only, enums over constants for finite sets.
- JavaScript: vanilla ES modules, no inline event handlers; core content must work without JavaScript.
- CSS: BEM class names, design tokens (custom properties) for every colour, spacing and type value, logical
  properties, `prefers-reduced-motion` respected.
- HTML: semantic elements, a strict heading hierarchy, ARIA only where HTML is not enough.
- Text: every user-facing string exists in English, French, Dutch and German.
- Comments: English, one to three lines, explaining why rather than what.

## Commit messages

[Conventional Commits](https://www.conventionalcommits.org/): `<type>(<scope>): <imperative summary>`, with
types `feat`, `fix`, `docs`, `perf`, `refactor`, `test`, `ci`, `build`, `chore` and `security`.
