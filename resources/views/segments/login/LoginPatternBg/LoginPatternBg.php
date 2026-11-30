<?php

namespace Resources\Views\Segments;

use App\Models\Part;
use App\Support\PartSetting;
use Illuminate\Support\Facades\File;

class LoginPatternBg
{
    public static function onAdd(?Part $part = null)
    {
        PartSetting::add($part, 'color1', 'COLOR', gfx()['primary'], __('Gradient color 1'), 6, ['name' => 'login-bg-color-1']);
        PartSetting::add($part, 'color2', 'COLOR', gfx()['secondary'], __('Gradient color 2'), 6, ['name' => 'login-bg-color-2']);
        PartSetting::add($part, 'png', 'FILE', null, __('Background pattern image'), 12);

        File::copy(__DIR__ . '/../../default-assets/pattern.png', public_path('upload/images/') . $part->area_name . '.' . $part->part . '.png');
    }

    public static function onRemove(?Part $part = null)
    {
    }

    public static function onMount(?Part $part = null)
    {
        return $part;
    }
}
