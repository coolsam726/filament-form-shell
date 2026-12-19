# Filament Form Shell

Odoo-style record pages for [Filament](https://filamentphp.com) v5: a control bar with pager and smart buttons, an action bar with a status indicator, and a sheet for the form body.

[![CI](https://img.shields.io/github/actions/workflow/status/coolsam726/filament-form-shell/tests.yml?branch=main&label=CI&style=for-the-badge&logo=github)](https://github.com/coolsam726/filament-form-shell/actions/workflows/tests.yml)
[![Coverage](https://img.shields.io/badge/coverage-100%25-brightgreen?style=for-the-badge)](https://github.com/coolsam726/filament-form-shell/actions/workflows/tests.yml)
[![Filament](https://img.shields.io/badge/Filament-5.x-fdae4b?style=for-the-badge)](https://filamentphp.com)
[![Packagist Downloads](https://img.shields.io/packagist/dt/coolsam/filament-form-shell?style=for-the-badge&logo=packagist&logoColor=white)](https://packagist.org/packages/coolsam/filament-form-shell)
[![PHP Version](https://img.shields.io/badge/PHP-8.3%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net)
[![License](https://img.shields.io/github/license/coolsam726/filament-form-shell?style=for-the-badge)](LICENSE.md)
[![Latest Version on Packagist](https://img.shields.io/packagist/v/coolsam/filament-form-shell?style=for-the-badge&logo=packagist&logoColor=white)](https://packagist.org/packages/coolsam/filament-form-shell)

![Filament Form Shell](./docs/images/thumbnail.png)

## Contents

- [Overview](#overview)
- [Requirements](#requirements)
- [Installation](#installation)
- [Usage](#usage)
- [Chatter](#chatter)
- [Testing](#testing)
- [License](#license)

## Overview

Filament Form Shell replaces the default Edit page chrome with the layout Odoo uses on invoices and other documents. The host page still owns Filament actions and the form schema. The shell arranges them.

## Requirements

| Package | Version |
|---------|---------|
| PHP | 8.3+ |
| Filament | 5.x |

## Installation

```bash
composer require coolsam/filament-form-shell
php artisan filament-form-shell:install
```

Register the plugin on the panel:

```php
use Coolsam\FormShell\FormShellPlugin;

$panel->plugin(FormShellPlugin::make());
```

## Usage

```php
use Coolsam\FormShell\Resources\Pages\FormShellEditRecord;
use Coolsam\FormShell\SmartButton;
use Coolsam\FormShell\StatusBar;

class EditInvoice extends FormShellEditRecord
{
    public function getFormShellSmartButtons(): array
    {
        return [
            SmartButton::make('payments')
                ->label('Payments')
                ->count($this->getRecord()->payments()->count())
                ->url('/payments'),
        ];
    }

    public function getFormShellStatus(): ?StatusBar
    {
        return StatusBar::make([
            'draft' => 'Draft',
            'posted' => 'Posted',
        ])->current($this->getRecord()->state);
    }
}
```

Header actions render in the action bar. The pager walks the resource query, including tenant scope.

## Chatter

When the same page also uses Filament Chatter, the shell renders the chatter side pane, including preview mode, in the right column.

## Testing

```bash
composer test
composer lint
composer analyse
```

## License

MIT. See [LICENSE.md](LICENSE.md).
