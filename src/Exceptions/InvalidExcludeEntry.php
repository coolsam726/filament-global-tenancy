<?php

declare(strict_types=1);

namespace Coolsam\GlobalTenancy\Exceptions;

use InvalidArgumentException;

class InvalidExcludeEntry extends InvalidArgumentException
{
    public static function make(mixed $entry): self
    {
        $label = is_string($entry) ? $entry : get_debug_type($entry);

        return new self(__('filament-global-tenancy::tenancy.invalid_exclude', [
            'entry' => $label,
        ]));
    }
}
