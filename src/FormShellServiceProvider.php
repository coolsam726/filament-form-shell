<?php

declare(strict_types=1);

namespace Coolsam\FormShell;

use Coolsam\FormShell\Commands\InstallCommand;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class FormShellServiceProvider extends PackageServiceProvider
{
    public static string $name = 'filament-form-shell';

    public function configurePackage(Package $package): void
    {
        $package
            ->name(static::$name)
            ->hasConfigFile()
            ->hasViews()
            ->hasTranslations()
            ->hasCommand(InstallCommand::class);
    }
}
