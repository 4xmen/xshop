<?php

namespace Resources\Views\Segments;

use App\Models\Part;
use App\Support\PartSetting;
use Illuminate\Support\Facades\File;

class ParallaxHeaderPin
{
    public static function onAdd(?Part $part = null)
    {
        if ($part === null) {
            return;
        }
        PartSetting::add($part, 'jpg', 'FILE', null, __('Default image'), 12);

        $source = __DIR__ . '/../../default-assets/bg.jpg';
        $target = public_path('upload/images/') . $part->area_name . '.' . $part->part . '.jpg';
        if (File::exists($source) && !File::exists($target)) {
            File::copy($source, $target);
        }
    }

    public static function onRemove(?Part $part = null)
    {
    }

    public static function onMount(?Part $part = null)
    {
        return $part;
    }
}
