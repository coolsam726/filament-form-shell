@php
    use Filament\Support\Facades\FilamentView;
    use Filament\Tables\Contracts\HasTable;
    use Filament\View\PanelsRenderHook;

    $usesChatter = $this->formShellUsesChatter();
    $pager = $this->getFormShellPager();
    $status = $this->getFormShellStatus();
    $smartButtons = array_values(array_filter(
        $this->getFormShellSmartButtons(),
        fn ($button): bool => $button->isVisible(),
    ));
    $headerActions = $this->getCachedHeaderActions();
@endphp

<div
    @class([
        'fi-page',
        'fi-height-full',
        'ffs-page',
        'fc-split-page' => $usesChatter,
        ...$this->getPageClasses(),
    ])
>
    {{ FilamentView::renderHook(PanelsRenderHook::PAGE_START, scopes: $this->getRenderHookScopes()) }}

    <div @class(['ffs-shell', 'fc-split' => $usesChatter]) @if ($usesChatter) style="--fc-chatter-width: 36%;" @endif>
        <div @class(['ffs-main', 'fc-split-main' => $usesChatter])>
            <div class="ffs-control-bar">
                <div class="ffs-control-start">
                    <a href="{{ $this->getFormShellIndexUrl() }}" class="ffs-back">
                        {{ __('filament-form-shell::form-shell.back') }}
                    </a>
                    <div class="ffs-title-block">
                        @if (filled($this->getFormShellEyebrow()))
                            <p class="ffs-eyebrow">{{ $this->getFormShellEyebrow() }}</p>
                        @endif
                        <h1 class="ffs-title">{{ $this->getFormShellTitle() }}</h1>
                    </div>
                    @if (is_array($pager))
                        <div class="ffs-pager" aria-label="{{ __('filament-form-shell::form-shell.pager.label', ['position' => $pager['position'], 'total' => $pager['total']]) }}">
                            <button
                                type="button"
                                class="ffs-pager-btn"
                                wire:click="previousFormShellRecord"
                                @disabled($pager['previous'] === null)
                                aria-label="{{ __('filament-form-shell::form-shell.pager.previous') }}"
                            >
                                ‹
                            </button>
                            <span class="ffs-pager-label">{{ $pager['position'] }} / {{ $pager['total'] }}</span>
                            <button
                                type="button"
                                class="ffs-pager-btn"
                                wire:click="nextFormShellRecord"
                                @disabled($pager['next'] === null)
                                aria-label="{{ __('filament-form-shell::form-shell.pager.next') }}"
                            >
                                ›
                            </button>
                        </div>
                    @endif
                </div>

                @if ($smartButtons !== [])
                    <div class="ffs-smart-buttons">
                        @foreach ($smartButtons as $button)
                            <a
                                href="{{ $button->getUrl() ?: '#' }}"
                                class="ffs-smart-button"
                                @if (! $button->getUrl()) onclick="return false;" @endif
                            >
                                <span class="ffs-smart-count">{{ $button->getCount() }}</span>
                                <span class="ffs-smart-label">{{ $button->getLabel() }}</span>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="ffs-action-bar">
                <div class="ffs-actions">
                    @if (filled($headerActions))
                        <x-filament::actions :actions="$headerActions" />
                    @endif
                </div>

                @if ($status)
                    <ol class="ffs-status" aria-label="Status">
                        @foreach ($status->getSteps() as $key => $label)
                            <li @class([
                                'ffs-status-step',
                                'is-current' => $status->isCurrent($key),
                                'is-complete' => $status->isComplete($key),
                            ])>
                                {{ $label }}
                            </li>
                        @endforeach
                    </ol>
                @endif
            </div>

            <div class="ffs-sheet">
                @if ($status?->getRibbon())
                    <div class="ffs-ribbon" aria-hidden="true">{{ $status->getRibbon() }}</div>
                @endif

                {{ $this->content }}
            </div>
        </div>

        @if ($usesChatter)
            @include('chatter::components.resizer')
            @include('chatter::components.side-pane')
        @endif
    </div>

    @if (! ($this instanceof HasTable))
        <x-filament-actions::modals />
    @endif

    {{ FilamentView::renderHook(PanelsRenderHook::PAGE_END, scopes: $this->getRenderHookScopes()) }}

    <x-filament-panels::unsaved-action-changes-alert />
</div>
