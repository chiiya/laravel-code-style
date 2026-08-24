<?php declare(strict_types=1);

namespace Chiiya\LaravelCodeStyle;

use Tighten\TLint\Formatters;
use Tighten\TLint\Linters\ApplyMiddlewareInRoutes;
use Tighten\TLint\Linters\ArrayParametersOverViewWith;
use Tighten\TLint\Linters\FullyQualifiedFacades;
use Tighten\TLint\Linters\MailableMethodsInBuild;
use Tighten\TLint\Linters\NoDatesPropertyOnModels;
use Tighten\TLint\Linters\NoDocBlocksForMigrationUpDown;
use Tighten\TLint\Linters\NoDumpDirectives;
use Tighten\TLint\Linters\NoJsonDirective;
use Tighten\TLint\Linters\NoLeadingSlashesOnRoutePaths;
use Tighten\TLint\Linters\NoRayDirective;
use Tighten\TLint\Linters\NoRequestAll;
use Tighten\TLint\Linters\NoSpaceAfterBladeDirectives;
use Tighten\TLint\Linters\QualifiedNamesOnlyForClassName;
use Tighten\TLint\Linters\RemoveLeadingSlashNamespaces;
use Tighten\TLint\Linters\RequestHelperFunctionWherePossible;
use Tighten\TLint\Linters\RequestValidation;
use Tighten\TLint\Linters\SpaceAfterBladeDirectives;
use Tighten\TLint\Linters\SpacesAroundBladeRenderContent;
use Tighten\TLint\Linters\UseAnonymousMigrations;
use Tighten\TLint\Presets\PresetInterface;

class TLintPreset implements PresetInterface
{
    public function getLinters(): array
    {
        return [
            ApplyMiddlewareInRoutes::class,
            ArrayParametersOverViewWith::class,
            FullyQualifiedFacades::class,
            MailableMethodsInBuild::class,
            NoDatesPropertyOnModels::class,
            NoDocBlocksForMigrationUpDown::class,
            NoDumpDirectives::class,
            NoJsonDirective::class,
            NoLeadingSlashesOnRoutePaths::class,
            NoRayDirective::class,
            NoRequestAll::class,
            NoSpaceAfterBladeDirectives::class,
            QualifiedNamesOnlyForClassName::class,
            RemoveLeadingSlashNamespaces::class,
            RequestHelperFunctionWherePossible::class,
            RequestValidation::class,
            SpaceAfterBladeDirectives::class,
            SpacesAroundBladeRenderContent::class,
            UseAnonymousMigrations::class,
        ];
    }

    public function getFormatters(): array
    {
        return [
            Formatters\ArrayParametersOverViewWith::class,
            Formatters\FullyQualifiedFacades::class,
            Formatters\MailableMethodsInBuild::class,
            Formatters\NoDatesPropertyOnModels::class,
            Formatters\NoDocBlocksForMigrationUpDown::class,
            Formatters\NoLeadingSlashesOnRoutePaths::class,
            Formatters\NoSpaceAfterBladeDirectives::class,
            Formatters\RemoveLeadingSlashNamespaces::class,
            Formatters\RequestHelperFunctionWherePossible::class,
            Formatters\RequestValidation::class,
            Formatters\SpaceAfterBladeDirectives::class,
            Formatters\SpacesAroundBladeRenderContent::class,
            Formatters\UseAnonymousMigrations::class,
        ];
    }
}
