# Filament Global Tenancy

Apply the same Filament **tenant model** to every panel from one config — with excludes by `PanelProvider` class. For any multi-panel Filament app.

[![CI](https://img.shields.io/github/actions/workflow/status/coolsam726/filament-global-tenancy/tests.yml?branch=main&label=CI&style=for-the-badge&logo=github)](https://github.com/coolsam726/filament-global-tenancy/actions/workflows/tests.yml)
[![Coverage](https://img.shields.io/badge/coverage-100%25-brightgreen?style=for-the-badge)](https://github.com/coolsam726/filament-global-tenancy/actions/workflows/tests.yml)
[![Filament](https://img.shields.io/badge/Filament-4.x%20%7C%205.x-fdae4b?style=for-the-badge)](https://filamentphp.com)
[![Packagist Downloads](https://img.shields.io/packagist/dt/coolsam/filament-global-tenancy?style=for-the-badge&logo=packagist&logoColor=white)](https://packagist.org/packages/coolsam/filament-global-tenancy)
[![PHP Version](https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net)
[![License](https://img.shields.io/github/license/coolsam726/filament-global-tenancy?style=for-the-badge)](LICENSE.md)
[![Latest Version on Packagist](https://img.shields.io/packagist/v/coolsam/filament-global-tenancy?style=for-the-badge&logo=packagist&logoColor=white)](https://packagist.org/packages/coolsam/filament-global-tenancy)

![Filament Global Tenancy](./docs/images/thumbnail.png)

## Contents

- [Overview](#overview)
- [Requirements](#requirements)
- [Installation](#installation)
- [Configuration](#configuration)
- [Usage](#usage)
- [Excluding panels](#excluding-panels)
- [Fluent API](#fluent-api)
- [Testing](#testing)
- [Changelog](#changelog)
- [Contributing](#contributing)
- [Security](#security)
- [License](#license)

## Overview

Filament tenancy is configured **per panel** (`->tenant(...)`). In a multi-panel app that means editing every `PanelProvider`. **Global Tenancy** registers a single `Panel::configureUsing` callback so every panel gets the same tenant model, slug, and ownership relationship — unless you exclude its provider or the panel already has tenancy.

<table>
<tr>
<th>Before</th>
<th>After</th>
</tr>
<tr>
<td valign="top">

```php
// Every PanelProvider...
->tenant(Team::class, slugAttribute: 'slug')

// FinancePanelProvider.php
// CrmPanelProvider.php
// HrPanelProvider.php
// ... x N panels
```

</td>
<td valign="top">

```php
// config/filament-global-tenancy.php
return [
    'enabled' => true,
    'model' => Team::class,
    'slug_attribute' => 'slug',
    'exclude' => [
        // MarketingPanelProvider::class,
    ],
];
```

</td>
</tr>
</table>

| Tenant switcher on one panel | Same tenancy on another panel |
|------------------------------|-------------------------------|
| ![Admin tenant menu](docs/images/admin-tenant-menu.png) | ![Finance with tenant](docs/images/finance-tenant-url.png) |

## Requirements

| Package | Version |
|---------|---------|
| PHP | 8.2+ |
| Filament | 4.5+ or 5.x |
| Laravel | 11.x – 13.x (via Filament / Testbench) |

Your app still needs a normal Filament tenancy setup: tenant model (`HasName`), User `HasTenants` (+ optional `HasDefaultTenant`), and membership tables.

This package only calls `Panel::tenant(...)`. It does not depend on nwidart modules, panel launchers, or any other Coolsam package.

## Installation

```bash
composer require coolsam/filament-global-tenancy
php artisan vendor:publish --tag=filament-global-tenancy-config
```

Publish translations (optional — all Filament locales are bundled):

```bash
php artisan vendor:publish --tag=filament-global-tenancy-translations
```

## Configuration

`config/filament-global-tenancy.php`:

```php
use App\Models\Team;
use App\Providers\Filament\MarketingPanelProvider;

return [
    'enabled' => true,
    'auto_register' => true,
    'model' => Team::class,
    'slug_attribute' => 'slug',
    'ownership_relationship' => null,
    'exclude' => [
        MarketingPanelProvider::class, // optional
    ],
];
```

| Key | Purpose |
|-----|---------|
| `enabled` | Opt-in switch (default `false`) |
| `auto_register` | Register `Panel::configureUsing` when enabled |
| `model` | Tenant Eloquent model class |
| `slug_attribute` | Passed to `Panel::tenant()` (e.g. `slug`) |
| `ownership_relationship` | Optional third argument to `Panel::tenant()` |
| `exclude` | List of **`PanelProvider` class names** to skip |

## Usage

1. Enable the package and set `model` (+ optional `slug_attribute`).
2. Keep your User / Team Filament contracts and DB as usual.
3. **Do not** add `->tenant()` to every panel provider — new panels pick it up automatically.
4. URLs become tenant-scoped: `/admin/acme-corp`, `/app/initech`, `/billing/acme-corp`.

Panels that already call `->tenant(...)` themselves are left alone.

### Resource data scoping

Enabling Filament tenancy also turns on **resource scoping** by default. Filament expects each resource model to have an ownership relationship named after your tenant (e.g. `team()` for `Team`).

If you only need the tenant for panel URLs / `Filament::getTenant()` and your models are **not** tenant-owned, disable scoping per resource:

```php
protected static bool $isScopedToTenant = false;
```

Or pass `ownership_relationship` / add real `team()` relations when you do want row-level isolation.

## Excluding panels

Exclude by **provider class**, not panel id:

```php
'exclude' => [
    \App\Providers\Filament\MarketingPanelProvider::class,
],
```

Invalid entries (non-`PanelProvider` classes) throw `Coolsam\GlobalTenancy\Exceptions\InvalidExcludeEntry`.

## Fluent API

In a service provider:

```php
use App\Models\Team;
use App\Providers\Filament\MarketingPanelProvider;
use Coolsam\GlobalTenancy\GlobalTenancy;

GlobalTenancy::configureUsing(function (GlobalTenancy $tenancy): void {
    $tenancy
        ->enabled()
        ->model(Team::class)
        ->slugAttribute('slug')
        ->exclude([
            MarketingPanelProvider::class,
        ]);
});
```

Call this early (e.g. `AppServiceProvider::boot`) so it applies when the package resolves `GlobalTenancy::make()` during boot.

## Testing

```bash
composer lint
composer analyse
composer test
composer test-coverage   # requires pcov/xdebug; asserts 100% line coverage of src/
```

## Changelog

See [CHANGELOG](CHANGELOG.md).

## Contributing

Please see [CONTRIBUTING](.github/CONTRIBUTING.md). Keep Pint / PHPStan / tests green and `src/` at 100% line coverage.

## Security

Please report vulnerabilities privately. See [SECURITY.md](SECURITY.md).

## License

[MIT](LICENSE.md) — Sam Maosa.
