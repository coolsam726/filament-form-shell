<?php

declare(strict_types=1);

namespace Coolsam\FormShell\Tests\Resources\Pages;

use Coolsam\FormShell\Resources\Pages\FormShellEditRecord;
use Coolsam\FormShell\SmartButton;
use Coolsam\FormShell\StatusBar;
use Coolsam\FormShell\Tests\Resources\DocumentResource;
use Filament\Actions\Action;

class EditDocument extends FormShellEditRecord
{
    protected static string $resource = DocumentResource::class;

    public function getFormShellSmartButtons(): array
    {
        return [
            SmartButton::make('payments')
                ->label('Payments')
                ->count(2)
                ->url('/payments'),
            SmartButton::make('empty')
                ->label('Empty')
                ->count(0),
        ];
    }

    public function getFormShellStatus(): ?StatusBar
    {
        $state = (string) $this->getRecord()->state;

        return StatusBar::make([
            'draft' => 'Draft',
            'posted' => 'Posted',
        ])
            ->current($state)
            ->ribbon($state === 'posted' ? 'PAID' : null);
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('confirm')->label('Confirm'),
        ];
    }
}
