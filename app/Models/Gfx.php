<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gfx extends Model
{
    use HasFactory;

    protected static function booted(): void
    {
        static::saved(fn() => app()->forgetInstance('xshop.gfx'));
        static::deleted(fn() => app()->forgetInstance('xshop.gfx'));
    }
}
