<?php

declare(strict_types=1);

namespace Coolsam\GlobalTenancy\Facades;

use Coolsam\GlobalTenancy\GlobalTenancy as GlobalTenancyManager;
use Illuminate\Support\Facades\Facade;

/**
 * @method static void configureUsing(\Closure $callback)
 * @method static GlobalTenancyManager make()
 * @method static void flushConfigureUsing()
 *
 * @see GlobalTenancyManager
 */
class GlobalTenancy extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return GlobalTenancyManager::class;
    }
}
