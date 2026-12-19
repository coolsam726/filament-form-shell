<?php

declare(strict_types=1);

namespace Coolsam\FormShell\Commands;

use Illuminate\Console\Command;

class InstallCommand extends Command
{
    protected $signature = 'filament-form-shell:install';

    protected $description = 'Publish the form shell stylesheet and remind the host to register the plugin';

    public function handle(): int
    {
        $this->call('vendor:publish', [
            '--tag' => 'filament-form-shell-config',
        ]);

        $exitCode = $this->call('filament:assets');

        if ($exitCode !== self::SUCCESS) {
            return $exitCode;
        }

        $this->components->info('Register Coolsam\\FormShell\\FormShellPlugin on the panel.');

        return self::SUCCESS;
    }
}
