<?php

declare(strict_types=1);

namespace Coolsam\GlobalTenancy\Tests\Providers;

use Coolsam\GlobalTenancy\Tests\Models\Team;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;

class ManualTenantPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('manual')
            ->path('manual')
            ->login()
            ->tenant(Team::class, slugAttribute: 'slug')
            ->pages([
                Dashboard::class,
            ]);
    }
}
