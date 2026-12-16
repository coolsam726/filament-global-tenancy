<?php

declare(strict_types=1);

namespace Coolsam\GlobalTenancy;

use Closure;
use Filament\Panel;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class GlobalTenancyServiceProvider extends PackageServiceProvider
{
    public static string $name = 'filament-global-tenancy';

    protected static bool $configureUsingRegistered = false;

    /** @var (Closure(): void)|null */
    protected static mixed $undoConfigureUsing = null;

    /**
     * @internal Reset between tests.
     */
    public static function flushConfigureUsingRegistration(): void
    {
        if (is_callable(static::$undoConfigureUsing)) {
            (static::$undoConfigureUsing)();
        }

        static::$undoConfigureUsing = null;
        static::$configureUsingRegistered = false;
    }

    public function configurePackage(Package $package): void
    {
        $package
            ->name(static::$name)
            ->hasConfigFile()
            ->hasTranslations();
    }

    public function packageRegistered(): void
    {
        $this->app->singleton(GlobalTenancy::class);
    }

    public function packageBooted(): void
    {
        if (static::$configureUsingRegistered) {
            return;
        }

        if (! (bool) config('filament-global-tenancy.auto_register', true)) {
            return;
        }

        $tenancy = GlobalTenancy::make();

        if (! $tenancy->isEnabled()) {
            return;
        }

        // Resolve excludes before registering configureUsing so Panel::make()
        // during resolution does not recurse into this callback.
        $excludedIds = $tenancy->resolveExcludedPanelIds($this->app);

        static::$undoConfigureUsing = Panel::configureUsing(function (Panel $panel) use ($tenancy, $excludedIds): void {
            $tenancy->applyTo($panel, $excludedIds);
        });

        static::$configureUsingRegistered = true;
    }
}
