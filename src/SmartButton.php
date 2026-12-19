<?php

declare(strict_types=1);

namespace Coolsam\FormShell;

use BackedEnum;
use Closure;
use Filament\Support\Concerns\EvaluatesClosures;
use Illuminate\Contracts\Support\Htmlable;

class SmartButton
{
    use EvaluatesClosures;

    protected string|Closure|null $label = null;

    protected string|BackedEnum|Htmlable|Closure|null $icon = null;

    protected int|Closure $count = 0;

    protected string|Closure|null $url = null;

    protected bool|Closure $visible = true;

    final public function __construct(
        protected string $name,
    ) {}

    public static function make(string $name): static
    {
        return app(static::class, ['name' => $name]);
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function label(string|Closure|null $label): static
    {
        $this->label = $label;

        return $this;
    }

    public function getLabel(): string
    {
        $label = $this->evaluate($this->label);

        return filled($label) ? (string) $label : str($this->name)->headline()->toString();
    }

    public function icon(string|BackedEnum|Htmlable|Closure|null $icon): static
    {
        $this->icon = $icon;

        return $this;
    }

    public function getIcon(): string|BackedEnum|Htmlable|null
    {
        return $this->evaluate($this->icon);
    }

    public function count(int|Closure $count): static
    {
        $this->count = $count;

        return $this;
    }

    public function getCount(): int
    {
        return max(0, (int) $this->evaluate($this->count));
    }

    public function url(string|Closure|null $url): static
    {
        $this->url = $url;

        return $this;
    }

    public function getUrl(): ?string
    {
        $url = $this->evaluate($this->url);

        return filled($url) ? (string) $url : null;
    }

    public function visible(bool|Closure $visible): static
    {
        $this->visible = $visible;

        return $this;
    }

    public function isVisible(): bool
    {
        if (! (bool) $this->evaluate($this->visible)) {
            return false;
        }

        return $this->getCount() > 0;
    }
}
