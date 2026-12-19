<?php

declare(strict_types=1);

namespace Coolsam\FormShell\Tests\Providers;

use Coolsam\FormShell\FormShellPlugin;
use Coolsam\FormShell\Tests\Resources\DocumentResource;
use Filament\Panel;
use Filament\PanelProvider;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('admin')
            ->default()
            ->path('admin')
            ->plugin(FormShellPlugin::make())
            ->resources([
                DocumentResource::class,
            ]);
    }
}
