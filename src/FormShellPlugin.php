<?php

declare(strict_types=1);

namespace Coolsam\FormShell;

use Filament\Contracts\Plugin;
use Filament\Panel;
use Filament\Support\Assets\Css;

class FormShellPlugin implements Plugin
{
    public static function make(): static
    {
        return app(static::class);
    }

    public function getId(): string
    {
        return 'form-shell';
    }

    public static function stylesheetPath(): string
    {
        return dirname(__DIR__).'/resources/css/form-shell.css';
    }

    public function register(Panel $panel): void
    {
        $panel->assets([
            Css::make('filament-form-shell', static::stylesheetPath()),
        ], 'coolsam/filament-form-shell');
    }

    public function boot(Panel $panel): void
    {
        //
    }
}
