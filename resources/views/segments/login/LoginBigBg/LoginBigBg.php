<?php

namespace Resources\Views\Segments;

use App\Models\Part;
use App\Support\PartSetting;
use Illuminate\Support\Facades\File;

class LoginBigBg
{
    public static function onAdd(?Part $part = null)
    {
        PartSetting::add($part, 'jpg', 'FILE', null, __('Background image'), 12);
        PartSetting::select($part, 'layout', [
            'overlay' => __('Form over image'),
            'split' => __('Image beside form'),
        ], 'overlay', __('Layout'), 6);

        File::copy(__DIR__ . '/../../default-assets/bg-girl.jpg', public_path('upload/images/') . $part->area_name . '.' . $part->part . '.jpg');
    }

    public static function onRemove(?Part $part = null)
    {
    }

    public static function onMount(?Part $part = null)
    {
        return $part;
    }
}
