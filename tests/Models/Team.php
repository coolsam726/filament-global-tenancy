<?php

declare(strict_types=1);

namespace Coolsam\GlobalTenancy\Tests\Models;

use Filament\Models\Contracts\HasName;
use Illuminate\Database\Eloquent\Model;

class Team extends Model implements HasName
{
    protected $guarded = [];

    public function getFilamentName(): string
    {
        return (string) $this->name;
    }
}
