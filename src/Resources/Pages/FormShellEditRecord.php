<?php

declare(strict_types=1);

namespace Coolsam\FormShell\Resources\Pages;

use Filament\Resources\Pages\EditRecord;
use Filament\Support\Enums\Width;

class FormShellEditRecord extends EditRecord
{
    use HasFormShell;

    protected string $view = 'filament-form-shell::pages.record';

    public function getMaxContentWidth(): Width|string|null
    {
        return Width::Full;
    }
}
