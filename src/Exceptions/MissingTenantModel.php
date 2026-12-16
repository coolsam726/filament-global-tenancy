<?php

declare(strict_types=1);

namespace Coolsam\GlobalTenancy\Exceptions;

use RuntimeException;

class MissingTenantModel extends RuntimeException
{
    public static function make(): self
    {
        return new self(__('filament-global-tenancy::tenancy.missing_model'));
    }
}
