<?php

namespace Resources\Views\Segments;

use App\Models\Part;
use App\Support\PartSetting;
use Illuminate\Support\Facades\File;

class ParallaxHeader
{
    public static function onAdd(?Part $part = null)
    {
        if ($part === null) {
            return;
        }
        PartSetting::add($part, 'jpg', 'FILE', null, __('Default image'), 6);
        PartSetting::select($part, 'layout', [
            'center' => __('Centered title'),
            'pin' => __('Title with content card'),
        ], 'center', __('Layout'), 6);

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
