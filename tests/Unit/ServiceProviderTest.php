<?php

declare(strict_types=1);

namespace Coolsam\GlobalTenancy\Tests\Unit;

use Coolsam\GlobalTenancy\GlobalTenancyServiceProvider;
use Coolsam\GlobalTenancy\Tests\TestCase;
use Filament\Facades\Filament;
use ReflectionProperty;

final class ServiceProviderTest extends TestCase
{
    public function test_package_booted_is_idempotent(): void
    {
        /** @var GlobalTenancyServiceProvider $provider */
        $provider = $this->app->getProvider(GlobalTenancyServiceProvider::class);
        $provider->packageBooted();
        $provider->packageBooted();

        $this->assertTrue(Filament::getPanel('admin')->hasTenancy());
        $this->assertFalse(Filament::getPanel('excluded')->hasTenancy());
    }

    public function test_flush_clears_registration_flag(): void
    {
        $flag = new ReflectionProperty(GlobalTenancyServiceProvider::class, 'configureUsingRegistered');
        $flag->setAccessible(true);

        $this->assertTrue($flag->getValue());

        GlobalTenancyServiceProvider::flushConfigureUsingRegistration();

        $this->assertFalse($flag->getValue());
    }
}
