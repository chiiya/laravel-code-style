# Changelog

All notable changes to `laravel-code-style` will be documented in this file.

## 4.1.1 - 2026-08-25

- **Removed `RequestStaticValidateToInjectRector`** — despite its name it converts *any* `request()` helper call in *any* class method into an injected `Request $request` parameter. Laravel only method-injects controller actions, so in event listeners, jobs, and other container-invoked classes this produced fatal `ArgumentCountError`s at dispatch time. It also contradicted the tlint preset's `RequestHelperFunctionWherePossible`, which pushes toward the `request()` helper.

## 4.1.0 - 2026-08-25

- **TLint preset slimmed** to the rules no other tool in the stack covers (Blade linting, route and request semantics). Removed four linters now redundant with 4.0.0: `NoDatesPropertyOnModels` and `UseAnonymousMigrations` (auto-fixed by the Rector rules `UnifyModelDatesWithCastsRector`/`AnonymousMigrationsRector`), `QualifiedNamesOnlyForClassName` and `RemoveLeadingSlashNamespaces` (covered by php-cs-fixer's `fully_qualified_strict_types` import handling and leading-slash fixers). Also removed `NoLeadingSlashesOnRoutePaths` — leading slashes on route paths are fine. Formatters were removed accordingly.

## 4.0.0 - 2026-08-24

Companion release to `chiiya/code-style-php` 4.0.0.

- **Minimum Laravel version is now 12** (`illuminate/contracts ^12.0|^13.0`).
- **New Laravel Rector layer**: added `driftingly/rector-laravel` with 62 hand-picked rules plus the 4 core Carbon rules, exposed as `Chiiya\LaravelCodeStyle\CodeStyle::RECTOR` (imports the base `Chiiya\CodeStyle\CodeStyle::RECTOR` set). Highlights: Eloquent relation generics for Larastan, `Model::query()` enforcement, collection cleanups, helper-style rules (`back()`, `to_route()`, `abort_if`), test modernization (`assertOk`, `fake()`, facade fakes), superglobal→facade conversions, anonymous migrations, `#[Scope]` attribute scopes, `whereLike()`, and closure-only container bindings (Laravel 12). The published `rector.php` stub now imports the Laravel set. Property→attribute rules (Laravel 13-only syntax, per rector-laravel's `laravel130-attributes` set) and `ModelCastsPropertyToCastsMethodRector` (the `$casts` property remains the house style) were deliberately excluded. Note: `#[Scope]` and `whereLike()` require recent Laravel 12 minors (12.19+/11.17+ respectively).
- **TLint preset**: added `FullyQualifiedFacades`, `NoDumpDirectives`, `NoLeadingSlashesOnRoutePaths`, `NoRayDirective`, `NoRequestAll` and `UseAnonymousMigrations`; registered all 13 available formatters so GrumPHP can auto-fix tlint findings (previously only one formatter was registered).
- **Fixed the published `phpstan.neon` stub**: the Larastan include pointed at the old `nunomaduro/larastan` path, and `checkMissingIterableValueType` is rejected by PHPStan 2.x — both broken for new projects.
- **Stubs**: `ecs.php` migrated to the `ECSConfig::configure()` builder format; `commented_out_function` removed from the php-cs-fixer stub (part of `@Chiiya:risky` since code-style-php 4.0.0).
- Requires `chiiya/code-style-php ^4.0`, `driftingly/rector-laravel ^2.5`, `tightenco/tlint ^9.6`.

## 1.0.0 - 2022-03-09

- Initial release
