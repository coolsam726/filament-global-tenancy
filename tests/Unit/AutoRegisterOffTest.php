<?php

declare(strict_types=1);

namespace Coolsam\GlobalTenancy\Tests\Unit;

use Coolsam\GlobalTenancy\GlobalTenancyServiceProvider;
use Coolsam\GlobalTenancy\Tests\Models\Team;
use Coolsam\GlobalTenancy\Tests\Models\User;
use Coolsam\GlobalTenancy\Tests\Providers\AdminPanelProvider;
use Filament\Actions\ActionsServiceProvider;
use Filament\Facades\Filament;
use Filament\FilamentServiceProvider;
use Filament\Forms\FormsServiceProvider;
use Filament\Infolists\InfolistsServiceProvider;
use Filament\Notifications\NotificationsServiceProvider;
use Filament\QueryBuilder\QueryBuilderServiceProvider;
use Filament\Schemas\SchemasServiceProvider;
use Filament\Support\SupportServiceProvider;
use Filament\Tables\TablesServiceProvider;
use Filament\Widgets\WidgetsServiceProvider;
use Livewire\LivewireServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;

final class AutoRegisterOffTest extends Orchestra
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
        ];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('app.key', 'base64:2fl+Ktvkfl+Fuz4Qp/A75G2RTiWVA/ZoKZvp6fiiM10=');
        $app['config']->set('auth.providers.users.model', User::class);
        $app['config']->set('filament-global-tenancy.enabled', true);
        $app['config']->set('filament-global-tenancy.auto_register', false);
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

    public function test_auto_register_false_skips_wiring(): void
    {
        $this->assertFalse(Filament::getPanel('admin')->hasTenancy());
    }
}
