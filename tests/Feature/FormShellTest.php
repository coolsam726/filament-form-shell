<?php

declare(strict_types=1);

namespace Coolsam\FormShell\Tests\Feature;

use Coolsam\FormShell\FormShellPlugin;
use Coolsam\FormShell\RecordPager;
use Coolsam\FormShell\SmartButton;
use Coolsam\FormShell\StatusBar;
use Coolsam\FormShell\Tests\Models\Document;
use Coolsam\FormShell\Tests\Models\User;
use Coolsam\FormShell\Tests\Resources\Pages\EditDocument;
use Coolsam\FormShell\Tests\Resources\Pages\EditDocumentWithoutShell;
use Coolsam\FormShell\Tests\TestCase;
use Filament\Facades\Filament;
use Filament\Support\Enums\Width;
use Livewire\Livewire;

class FormShellTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Filament::setCurrentPanel(Filament::getPanel('admin'));
        Filament::bootCurrentPanel();
    }

    public function test_plugin_registers_the_stylesheet(): void
    {
        $plugin = FormShellPlugin::make();

        $this->assertSame('form-shell', $plugin->getId());
        $this->assertFileExists(FormShellPlugin::stylesheetPath());

        $plugin->register(Filament::getPanel('admin'));
        $plugin->boot(Filament::getPanel('admin'));
    }

    public function test_smart_buttons_hide_when_the_count_is_zero(): void
    {
        $visible = SmartButton::make('payments')->label('Payments')->count(3)->url('/payments');
        $hidden = SmartButton::make('orders')->count(0);
        $forced = SmartButton::make('forced')->count(4)->visible(false);

        $this->assertSame('payments', $visible->getName());
        $this->assertSame('Payments', $visible->getLabel());
        $this->assertSame('/payments', $visible->getUrl());
        $this->assertTrue($visible->isVisible());
        $this->assertSame('Orders', $hidden->getLabel());
        $this->assertFalse($hidden->isVisible());
        $this->assertFalse($forced->isVisible());
        $this->assertNull(SmartButton::make('plain')->url(null)->getUrl());
        $this->assertSame('heroicon-o-banknotes', SmartButton::make('icon')->icon('heroicon-o-banknotes')->getIcon());
    }

    public function test_status_bar_marks_the_current_step_and_ribbon(): void
    {
        $status = StatusBar::make([
            'draft' => 'Draft',
            'posted' => 'Posted',
        ])->current('posted')->ribbon('PAID');

        $this->assertSame(['draft' => 'Draft', 'posted' => 'Posted'], $status->getSteps());
        $this->assertTrue($status->isCurrent('posted'));
        $this->assertTrue($status->isComplete('draft'));
        $this->assertFalse($status->isComplete('posted'));
        $this->assertSame('PAID', $status->getRibbon());
        $this->assertNull(StatusBar::make(['draft' => 'Draft'])->getCurrent());
        $this->assertFalse(StatusBar::make(['draft' => 'Draft'])->isComplete('draft'));
        $this->assertFalse(StatusBar::make(['draft' => 'Draft'])->current('missing')->isComplete('draft'));
        $this->assertNull(StatusBar::make(['draft' => 'Draft'])->ribbon('')->getRibbon());
    }

    public function test_pager_locates_the_record_in_the_query(): void
    {
        $first = Document::query()->create(['name' => 'INV/1', 'state' => 'draft']);
        $second = Document::query()->create(['name' => 'INV/2', 'state' => 'posted']);

        $located = RecordPager::locate($second, Document::query()->orderBy('id'));

        $this->assertSame(2, $located['position']);
        $this->assertSame(2, $located['total']);
        $this->assertSame($first->id, $located['previous']);
        $this->assertNull($located['next']);

        $missing = RecordPager::locate($second, Document::query()->where('name', 'none'));
        $this->assertSame(1, $missing['position']);
        $this->assertNull($missing['previous']);
    }

    public function test_the_edit_page_renders_the_odoo_shell(): void
    {
        $user = User::query()->create(['name' => 'Staff', 'email' => 'staff@example.com']);
        $first = Document::query()->create(['name' => 'INV/1', 'state' => 'draft']);
        Document::query()->create(['name' => 'INV/2', 'state' => 'posted']);

        $this->actingAs($user);

        $component = Livewire::test(EditDocument::class, [
            'record' => $first->getKey(),
        ])->assertOk();

        $html = $component->html();

        $this->assertStringContainsString('ffs-page', $html);
        $this->assertStringContainsString('Customer Invoice', $html);
        $this->assertStringContainsString('INV/1', $html);
        $this->assertStringContainsString('1 / 2', $html);
        $this->assertStringContainsString('Payments', $html);
        $this->assertStringNotContainsString('Empty', $html);
        $this->assertStringContainsString('Confirm', $html);
        $this->assertStringContainsString('Draft', $html);
        $this->assertSame(Width::Full, $component->instance()->getMaxContentWidth());
        $this->assertFalse($component->instance()->formShellUsesChatter());

        $component->call('nextFormShellRecord');
        $component->call('previousFormShellRecord');
    }

    public function test_pager_can_be_disabled(): void
    {
        config()->set('filament-form-shell.pager', false);

        $user = User::query()->create(['name' => 'Staff', 'email' => 'staff2@example.com']);
        $document = Document::query()->create(['name' => 'INV/9', 'state' => 'draft']);

        $this->actingAs($user);

        $this->assertNull(
            Livewire::test(EditDocument::class, [
                'record' => $document->getKey(),
            ])->instance()->getFormShellPager(),
        );
    }

    public function test_disabled_shell_skips_the_pager(): void
    {
        $user = User::query()->create(['name' => 'Staff', 'email' => 'staff3@example.com']);
        $document = Document::query()->create(['name' => 'INV/3', 'state' => 'draft']);

        $this->actingAs($user);

        $this->assertNull(
            Livewire::test(EditDocumentWithoutShell::class, [
                'record' => $document->getKey(),
            ])->instance()->getFormShellPager(),
        );
    }

    public function test_install_command_publishes_assets(): void
    {
        $this->artisan('filament-form-shell:install')->assertSuccessful();
    }
}
