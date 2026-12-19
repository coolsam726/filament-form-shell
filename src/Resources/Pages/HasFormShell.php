<?php

declare(strict_types=1);

namespace Coolsam\FormShell\Resources\Pages;

use Coolsam\FormShell\RecordPager;
use Coolsam\FormShell\SmartButton;
use Coolsam\FormShell\StatusBar;

trait HasFormShell
{
    public function formShellIsEnabled(): bool
    {
        return true;
    }

    public function getFormShellEyebrow(): ?string
    {
        return static::getResource()::getModelLabel();
    }

    public function getFormShellTitle(): string
    {
        $record = $this->getRecord();
        $title = static::getResource()::getRecordTitle($record);

        return filled($title) ? (string) $title : (string) $record->getKey();
    }

    /**
     * @return array<int, SmartButton>
     */
    public function getFormShellSmartButtons(): array
    {
        return [];
    }

    public function getFormShellStatus(): ?StatusBar
    {
        return null;
    }

    /**
     * @return array{position: int, total: int, previous: int|string|null, next: int|string|null}|null
     */
    public function getFormShellPager(): ?array
    {
        if (! $this->formShellIsEnabled() || ! (bool) config('filament-form-shell.pager', true)) {
            return null;
        }

        $record = $this->getRecord();

        return RecordPager::locate($record, static::getResource()::getEloquentQuery());
    }

    public function getFormShellIndexUrl(): string
    {
        return static::getResource()::getUrl('index');
    }

    public function previousFormShellRecord(): void
    {
        $this->redirectFormShellRecord($this->getFormShellPager()['previous'] ?? null);
    }

    public function nextFormShellRecord(): void
    {
        $this->redirectFormShellRecord($this->getFormShellPager()['next'] ?? null);
    }

    public function formShellUsesChatter(): bool
    {
        return method_exists($this, 'chatterIsEnabled') && $this->chatterIsEnabled();
    }

    protected function redirectFormShellRecord(int|string|null $key): void
    {
        if ($key === null) {
            return;
        }

        $this->redirect(static::getResource()::getUrl('edit', ['record' => $key]));
    }
}
