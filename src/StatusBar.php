<?php

declare(strict_types=1);

namespace Coolsam\FormShell;

use Closure;
use Filament\Support\Concerns\EvaluatesClosures;

class StatusBar
{
    use EvaluatesClosures;

    /**
     * @param  array<string, string>  $steps
     */
    final public function __construct(
        protected array $steps,
    ) {}

    protected string|Closure|null $current = null;

    protected string|Closure|null $ribbon = null;

    /**
     * @param  array<string, string>  $steps
     */
    public static function make(array $steps): static
    {
        return app(static::class, ['steps' => $steps]);
    }

    /**
     * @return array<string, string>
     */
    public function getSteps(): array
    {
        return $this->steps;
    }

    public function current(string|Closure|null $current): static
    {
        $this->current = $current;

        return $this;
    }

    public function getCurrent(): ?string
    {
        $current = $this->evaluate($this->current);

        return filled($current) ? (string) $current : null;
    }

    public function ribbon(string|Closure|null $ribbon): static
    {
        $this->ribbon = $ribbon;

        return $this;
    }

    public function getRibbon(): ?string
    {
        $ribbon = $this->evaluate($this->ribbon);

        return filled($ribbon) ? (string) $ribbon : null;
    }

    public function isCurrent(string $step): bool
    {
        return $this->getCurrent() === $step;
    }

    public function isComplete(string $step): bool
    {
        $current = $this->getCurrent();

        if ($current === null) {
            return false;
        }

        $keys = array_keys($this->steps);
        $currentIndex = array_search($current, $keys, true);
        $stepIndex = array_search($step, $keys, true);

        if ($currentIndex === false || $stepIndex === false) {
            return false;
        }

        return $stepIndex < $currentIndex;
    }
}
