# AGENTS.md

Guidance for coding agents working in this repository.

## Project overview

`konradmichalik/typo3-backend-themes` is a TYPO3 extension (`typo3_backend_themes`) that lets editors choose custom backend color themes: a primary color, optional sidebar and header overrides, and dark mode overrides. Themes are database records (`tx_typo3backendthemes_theme`, root level) and are applied by injecting CSS custom properties into every backend response. The underlying TYPO3 backend theming system (design tokens) is still evolving.

- Supported PHP and TYPO3 versions: `require` in `composer.json` (TYPO3 14 only)
- Color handling: `konradmichalik/php-color`
- License: GPL-2.0-or-later

## Structure

```text
Classes/
  Backend/Form/    ThemePreviewElement (FormEngine node), ThemeItemsProcFunc (theme dropdown)
  Controller/      CssController (AJAX route returning generated CSS)
  Hook/            DataHandlerHook (single default theme flag)
  Middleware/      ThemeCssInjectionMiddleware
  Service/         ThemeService, CssGenerator
Configuration/     TCA, Services.yaml, RequestMiddlewares.php, Backend/AjaxRoutes.php, JavaScriptModules.php, Icons.php
Resources/
  Public/JavaScript/  theme-live.js, theme-preview.js
  Private/Language, Private/Libs
Tests/
  Unit/            Unit tests
  CGL/             Separate composer project for code style, static analysis and rector
docs/images/       Screenshots for the README
.ddev/             DDEV setup, TYPO3 instance under .Build/14
```

How the pieces fit:

- `ThemeService::resolveUserTheme()` is the only mapping from `$BE_USER->uc['theme']` to a theme record. Custom themes are stored as `custom_<uid>`, anything else is a stock TYPO3 theme and the extension does nothing.
- `ThemeCssInjectionMiddleware` (after authentication) asks `CssGenerator` for a CSS block and adds it inline through `PageRenderer::addCssInlineBlock`.
- `CssGenerator` validates colors via `Color::fromHex()`, overrides TYPO3 design tokens and derives dark mode and accent colors with `light-dark()` and relative `hsl(from ...)`. Change these derivation rules with care.
- `theme-live.js` fetches fresh CSS from the `backend_themes_css` AJAX route to re-style the shell after a theme change without a full reload.

Where to add things:

- New theme field: TCA in `Configuration/TCA`, `ext_tables.sql`, `CssGenerator`, and a test in `Tests/Unit/Service/CssGeneratorTest.php`.
- New CSS variable: `CssGenerator::generate()` only. The extension injects CSS inline on purpose, do not add CSS files.
- New backend behavior tied to themes: a middleware in `Classes/Middleware` plus an entry in `Configuration/RequestMiddlewares.php`.

## Development commands

All development happens inside DDEV.

```bash
ddev start
ddev composer install
ddev install 14            # TYPO3 v14 instance in .Build/14
ddev launch
ddev 14 typo3 cache:flush
```

## Testing

```bash
ddev composer test
ddev composer test:coverage
ddev composer test -- --filter CssGeneratorTest
```

- Only a unit suite exists (`phpunit.xml`, `Tests/Unit`). There is no functional or E2E suite.
- Mock `ConnectionPool` and `QueryBuilder` instead of booting TYPO3.
- CI runs the reusable `tests-typo3` workflow on the PHP and TYPO3 versions in `.github/workflows/tests.yml`, with highest and lowest dependencies. `phpunit.xml` fails on warnings and risky tests, coverage uses pcov.
- CI also runs `composer lint:translations` (keys used by no code, references to missing keys, XLIFF structure). See CONTRIBUTING.md to run it locally. Keys built at runtime go into `Configuration/TranslationValidator.yaml` under `orphans.suppressions`, each with a comment.
- `.github/workflows/docs-check.yml` runs the shared repo-docs check (check-docs and markdownlint) on pull requests and pushes to `main`.

## Code style and static analysis

```bash
ddev cgl lint              # composer normalize, editorconfig (whole repository), language files, PHP-CS-Fixer (dry run)
ddev cgl fix
ddev cgl sca               # PHPStan
ddev cgl migration         # Rector
ddev cgl analyze           # missing and unused Composer dependencies
```

- PHP-CS-Fixer with `konradmichalik/php-cs-fixer-preset` (`Tests/CGL/.php-cs-fixer.php`). Run `ddev cgl fix:php` instead of formatting by hand. The file header copyright year comes from the Copier answer `copyright_year`, rendered into `Tests/CGL/.php-cs-fixer.php`.
- PHPStan level 8 with `konradmichalik/phpstan-typo3-preset` (`Tests/CGL/phpstan.neon`). Exceptions go below the marked line with a comment, the baseline is a last resort
- Dead code detection runs inside `sca`, usages in tests do not count. Public API that nothing in the repository calls needs `@api`
- The ttt rule `ttt.directGlobalState` flags direct changes of `$GLOBALS` in tests, set global state through ttt attributes
- Exception codes lie between `1000000000` and `2147483647` and are unique. Read the time from the injected `Context`, not from `time()`
- Services are `final readonly` with constructor injection. `Configuration/Services.yaml` autowires `Classes/`, only services used by FormEngine or DataHandler hooks are `public`.
- Strict types and PHP 8.2 syntax throughout.
- CI runs the CGL workflow through a reusable workflow.
- `rector/rector` and `phpstan/phpstan` move together in `Tests/CGL/composer.json`, because Rector releases require a matching PHPStan version (see the template's CONVENTIONS.md)

## Git workflow

- Commit format: `<type>: <description>`
- The type is mandatory on commits and on PR titles. `.github/workflows/pr-labels.yml` turns it into a label and `.github/release.yml` sorts the generated release notes by it: `feat` and `perf` are Improved, `fix` is Fixed, `docs` is Documentation, `chore(deps)` is Dependencies, `refactor`, `test`, `ci`, `build`, `style`, `release` and `chore` are Changed. The scope `security` (`fix(security):`) marks a security fix, a `!` (`feat!:`) a breaking change
- Types: `feat`, `fix`, `refactor`, `docs`, `test`, `chore`, `perf`, `ci`
- No co-author trailers
- One commit per logical change
- Open a pull request with a clear description.
