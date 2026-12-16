<?php

declare(strict_types=1);

namespace Coolsam\GlobalTenancy\Tests\Unit;

use Coolsam\GlobalTenancy\GlobalTenancyServiceProvider;
use Coolsam\GlobalTenancy\Tests\Models\Team;
use Coolsam\GlobalTenancy\Tests\Models\User;
use Coolsam\GlobalTenancy\Tests\Providers\AdminPanelProvider;
use Coolsam\GlobalTenancy\Tests\Providers\AppPanelProvider;
use Filament\Actions\ActionsServiceProvider;
use Filament\Facades\Filament;
use Filament\FilamentServiceProvider;
use Filament\Forms\FormsServiceProvider;
use Filament\Infolists\InfolistsServiceProvider;
use Filament\Notifications\NotificationsServiceProvider;
use Filament\Panel;
use Filament\QueryBuilder\QueryBuilderServiceProvider;
use Filament\Schemas\SchemasServiceProvider;
use Filament\Support\SupportServiceProvider;
use Filament\Tables\TablesServiceProvider;
use Filament\Widgets\WidgetsServiceProvider;
use Livewire\LivewireServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;

final class DisabledGlobalTenancyTest extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [
            LivewireServiceProvider::class,
            SupportServiceProvider::class,
            ActionsServiceProvider::class,
            FormsServiceProvider::class,
            InfolistsServiceProvider::class,
            NotificationsServiceProvider::class,
            SchemasServiceProvider::class,
            TablesServiceProvider::class,
            WidgetsServiceProvider::class,
            QueryBuilderServiceProvider::class,
            GlobalTenancyServiceProvider::class,
            FilamentServiceProvider::class,
            AdminPanelProvider::class,
            AppPanelProvider::class,
        ];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('app.key', 'base64:2fl+Ktvkfl+Fuz4Qp/A75G2RTiWVA/ZoKZvp6fiiM10=');
        $app['config']->set('auth.providers.users.model', User::class);
        $app['config']->set('filament-global-tenancy.enabled', false);
        $app['config']->set('filament-global-tenancy.auto_register', true);
        $app['config']->set('filament-global-tenancy.model', Team::class);
    }

    protected function setUp(): void
    {
        GlobalTenancyServiceProvider::flushConfigureUsingRegistration();

        parent::setUp();
    }

    protected function tearDown(): void
    {
        GlobalTenancyServiceProvider::flushConfigureUsingRegistration();

        parent::tearDown();
    }

    public function test_disabled_config_does_not_apply_tenancy(): void
    {
        $this->assertFalse(Filament::getPanel('admin')->hasTenancy());
        $this->assertFalse(Filament::getPanel('app')->hasTenancy());
        $this->assertFalse(Panel::make()->id('runtime')->hasTenancy());
    }
}
