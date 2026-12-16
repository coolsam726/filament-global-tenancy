<?php

declare(strict_types=1);

namespace Coolsam\GlobalTenancy\Tests;

use BladeUI\Heroicons\BladeHeroiconsServiceProvider;
use BladeUI\Icons\BladeIconsServiceProvider;
use Coolsam\GlobalTenancy\GlobalTenancy;
use Coolsam\GlobalTenancy\GlobalTenancyServiceProvider;
use Coolsam\GlobalTenancy\Tests\Models\Team;
use Coolsam\GlobalTenancy\Tests\Models\User;
use Coolsam\GlobalTenancy\Tests\Providers\AdminPanelProvider;
use Coolsam\GlobalTenancy\Tests\Providers\AppPanelProvider;
use Coolsam\GlobalTenancy\Tests\Providers\ExcludedPanelProvider;
use Coolsam\GlobalTenancy\Tests\Providers\ManualTenantPanelProvider;
use Filament\Actions\ActionsServiceProvider;
use Filament\FilamentServiceProvider;
use Filament\Forms\FormsServiceProvider;
use Filament\Infolists\InfolistsServiceProvider;
use Filament\Notifications\NotificationsServiceProvider;
use Filament\QueryBuilder\QueryBuilderServiceProvider;
use Filament\Schemas\SchemasServiceProvider;
use Filament\Support\SupportServiceProvider;
use Filament\Tables\TablesServiceProvider;
use Filament\Widgets\WidgetsServiceProvider;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Livewire\LivewireServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [
            LivewireServiceProvider::class,
            BladeIconsServiceProvider::class,
            BladeHeroiconsServiceProvider::class,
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
            ExcludedPanelProvider::class,
            ManualTenantPanelProvider::class,
        ];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('app.key', 'base64:2fl+Ktvkfl+Fuz4Qp/A75G2RTiWVA/ZoKZvp6fiiM10=');
        $app['config']->set('database.default', 'sqlite');
        $app['config']->set('database.connections.sqlite', [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
            'foreign_key_constraints' => true,
        ]);
        $app['config']->set('auth.providers.users.model', User::class);
        $app['config']->set('auth.guards.web.driver', 'session');
        $app['config']->set('auth.guards.web.provider', 'users');
        $app['config']->set('mail.default', 'array');
        $app['config']->set('queue.default', 'sync');
        $app['config']->set('broadcasting.default', 'null');

        $app['config']->set('filament-global-tenancy.enabled', true);
        $app['config']->set('filament-global-tenancy.auto_register', true);
        $app['config']->set('filament-global-tenancy.model', Team::class);
        $app['config']->set('filament-global-tenancy.slug_attribute', 'slug');
        $app['config']->set('filament-global-tenancy.ownership_relationship', null);
        $app['config']->set('filament-global-tenancy.exclude', [
            ExcludedPanelProvider::class,
        ]);
    }

    protected function setUp(): void
    {
        GlobalTenancyServiceProvider::flushConfigureUsingRegistration();
        GlobalTenancy::flushConfigureUsing();

        parent::setUp();

        Schema::create('users', function (Blueprint $table): void {
            $table->id();
            $table->string('name')->nullable();
            $table->string('email')->nullable();
            $table->string('password')->nullable();
        });

        Schema::create('teams', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->timestamps();
        });

        Schema::create('team_user', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('team_id');
            $table->foreignId('user_id');
        });
    }

    protected function tearDown(): void
    {
        GlobalTenancyServiceProvider::flushConfigureUsingRegistration();
        GlobalTenancy::flushConfigureUsing();

        parent::tearDown();
    }
}
