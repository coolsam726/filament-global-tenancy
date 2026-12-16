<?php

declare(strict_types=1);

namespace Coolsam\GlobalTenancy\Tests\Providers;

use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;

class AppPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('app')
            ->path('app')
            ->login()
            ->pages([
                Dashboard::class,
            ]);
    }
}
