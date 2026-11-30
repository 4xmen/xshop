<?php

namespace Resources\Views\Segments;

use App\Models\Part;
use App\Support\PartSetting;

class LatestProducts
{
    public static function onAdd(?Part $part = null)
    {
        PartSetting::add($part, 'title', 'TEXT', __('Latest products'), __('Title'), 6);
        PartSetting::add($part, 'subtitle', 'TEXT', '', __('Subtitle'), 6);
        PartSetting::add($part, 'limit', 'NUMBER', 4, __('Items count'), 4);
        PartSetting::select($part, 'layout', [
            'grid' => __('Grid'),
            'scroller' => __('Horizontal scroll'),
        ], 'grid', __('Layout'), 4);
        PartSetting::select($part, 'variant', [
            'default' => __('Default'),
            'surface' => __('Surface'),
        ], 'default', __('Background'), 4);
    }

    public static function onRemove(?Part $part = null)
    {
    }

    public static function onMount(?Part $part = null)
    {
        return $part;
    }
}
