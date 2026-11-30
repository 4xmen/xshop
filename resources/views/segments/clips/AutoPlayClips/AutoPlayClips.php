<?php

namespace Resources\Views\Segments;

use App\Models\Part;
use App\Support\PartSetting;

class AutoPlayClips
{
    public static function onAdd(?Part $part = null)
    {
        PartSetting::add($part, 'title', 'TEXT', __('Clips list'), __('Title'), 6);
        PartSetting::add($part, 'limit', 'NUMBER', 4, __('Items count'), 6, ['xmin' => 2, 'xmax' => 12]);
        PartSetting::select($part, 'layout', [
            'preview' => __('Hover preview'),
            'mosaic' => __('Mosaic'),
            'grid' => __('Grid'),
        ], 'preview', __('Layout'), 6);
        PartSetting::select($part, 'variant', [
            'default' => __('Default'),
            'surface' => __('Surface'),
        ], 'default', __('Background'), 6);
    }

    public static function onRemove(?Part $part = null)
    {
    }

    public static function onMount(?Part $part = null)
    {
        return $part;
    }
}
