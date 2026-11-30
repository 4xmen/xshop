<?php

namespace Resources\Views\Segments;

use App\Models\Part;
use App\Support\PartSetting;

class MainCategoriesSlider
{
    public static function onAdd(?Part $part = null)
    {
        PartSetting::add($part, 'title', 'TEXT', 'Main categories', __('Title'), 6);
        PartSetting::add($part, 'limit', 'NUMBER', 10, __('Items count'), 6, ['xmin' => 1, 'xmax' => 24]);
        PartSetting::select($part, 'layout', [
            'slider' => __('Slider'),
            'grid' => __('Grid'),
            'icons' => __('Icons'),
        ], 'slider', __('Layout'), 6);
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
