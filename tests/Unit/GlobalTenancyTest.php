<?php

declare(strict_types=1);

namespace Coolsam\GlobalTenancy\Tests\Unit;

use Coolsam\GlobalTenancy\Exceptions\InvalidExcludeEntry;
use Coolsam\GlobalTenancy\Exceptions\MissingTenantModel;
use Coolsam\GlobalTenancy\Facades\GlobalTenancy as GlobalTenancyFacade;
use Coolsam\GlobalTenancy\GlobalTenancy;
use Coolsam\GlobalTenancy\Tests\Models\Team;
use Coolsam\GlobalTenancy\Tests\Providers\AdminPanelProvider;
use Coolsam\GlobalTenancy\Tests\Providers\ExcludedPanelProvider;
use Coolsam\GlobalTenancy\Tests\TestCase;
use Filament\Facades\Filament;
use Filament\Panel;

final class GlobalTenancyTest extends TestCase
{
    public function test_it_applies_tenancy_to_included_panels(): void
    {
        $admin = Filament::getPanel('admin');
        $app = Filament::getPanel('app');

        $this->assertTrue($admin->hasTenancy());
        $this->assertTrue($app->hasTenancy());
        $this->assertSame(Team::class, $admin->getTenantModel());
        $this->assertSame('slug', $admin->getTenantSlugAttribute());
    }

    public function test_it_skips_excluded_panel_providers(): void
    {
        $excluded = Filament::getPanel('excluded');

        $this->assertFalse($excluded->hasTenancy());
    }

    public function test_it_leaves_manually_tenanted_panels_alone(): void
    {
        $manual = Filament::getPanel('manual');

        $this->assertTrue($manual->hasTenancy());
        $this->assertSame(Team::class, $manual->getTenantModel());
        $this->assertSame('slug', $manual->getTenantSlugAttribute());
    }

    public function test_fluent_api_and_facade_make(): void
    {
        GlobalTenancy::configureUsing(function (GlobalTenancy $tenancy): void {
            $tenancy
                ->enabled(true)
                ->model(Team::class)
                ->slugAttribute('slug')
                ->ownershipRelationship('teams')
                ->exclude([ExcludedPanelProvider::class]);
        });

        $tenancy = GlobalTenancyFacade::make();

        $this->assertTrue($tenancy->isEnabled());
        $this->assertSame(Team::class, $tenancy->getModel());
        $this->assertSame('slug', $tenancy->getSlugAttribute());
        $this->assertSame('teams', $tenancy->getOwnershipRelationship());
        $this->assertSame([ExcludedPanelProvider::class], $tenancy->getExclude());
        $this->assertSame(['excluded'], $tenancy->resolveExcludedPanelIds());
    }

    public function test_closures_are_evaluated(): void
    {
        $tenancy = GlobalTenancy::make()
            ->enabled(fn (): bool => true)
            ->model(fn (): string => Team::class)
            ->slugAttribute(fn (): string => 'uuid')
            ->ownershipRelationship(fn (): ?string => null)
            ->exclude(fn (): array => [AdminPanelProvider::class]);

        $this->assertTrue($tenancy->isEnabled());
        $this->assertSame(Team::class, $tenancy->getModel());
        $this->assertSame('uuid', $tenancy->getSlugAttribute());
        $this->assertNull($tenancy->getOwnershipRelationship());
        $this->assertSame(['admin'], $tenancy->resolveExcludedPanelIds());
    }

    public function test_invalid_exclude_entry_throws(): void
    {
        $this->expectException(InvalidExcludeEntry::class);

        GlobalTenancy::make()->exclude(['admin'])->getExclude();
    }

    public function test_invalid_exclude_non_string_throws(): void
    {
        $this->expectException(InvalidExcludeEntry::class);

        GlobalTenancy::make()->exclude([123])->getExclude();
    }

    public function test_missing_model_throws(): void
    {
        config()->set('filament-global-tenancy.model', null);

        $this->expectException(MissingTenantModel::class);

        GlobalTenancy::make()->getModel();
    }

    public function test_missing_model_throws_when_class_does_not_exist(): void
    {
        config()->set('filament-global-tenancy.model', 'App\\DoesNotExistTenant');

        $this->expectException(MissingTenantModel::class);

        GlobalTenancy::make()->getModel();
    }

    public function test_blank_slug_and_ownership_fall_back_to_null(): void
    {
        $tenancy = GlobalTenancy::make()
            ->slugAttribute('')
            ->ownershipRelationship('');

        $this->assertNull($tenancy->getSlugAttribute());
        $this->assertNull($tenancy->getOwnershipRelationship());
    }

    public function test_apply_to_skips_when_already_tenanted(): void
    {
        $panel = Panel::make()->id('pre')->tenant(Team::class);
        $tenancy = GlobalTenancy::make()->model(Team::class)->slugAttribute('slug');

        $tenancy->applyTo($panel, []);

        $this->assertSame(Team::class, $panel->getTenantModel());
        $this->assertNull($panel->getTenantSlugAttribute());
    }

    public function test_apply_to_skips_excluded_ids(): void
    {
        $panel = Panel::make()->id('excluded');
        $tenancy = GlobalTenancy::make()->model(Team::class);

        $tenancy->applyTo($panel, ['excluded']);

        $this->assertFalse($panel->hasTenancy());
    }

    public function test_get_exclude_returns_empty_for_non_array_config(): void
    {
        config()->set('filament-global-tenancy.exclude', 'nope');

        $this->assertSame([], GlobalTenancy::make()->getExclude());
    }

    public function test_is_enabled_reads_config_when_unset(): void
    {
        $tenancy = new GlobalTenancy;
        config()->set('filament-global-tenancy.enabled', false);

        $this->assertFalse($tenancy->isEnabled());

        config()->set('filament-global-tenancy.enabled', true);

        $this->assertTrue($tenancy->isEnabled());
    }
}
