<?php

namespace Resources\Views\Segments;

use App\Models\Part;
use App\Support\PartSetting;

class GridGallery
{
    public static function onAdd(?Part $part = null)
    {
        PartSetting::add($part, 'title', 'TEXT', __('Galleries'), __('Title'), 6);
        PartSetting::add($part, 'limit', 'NUMBER', 3, __('Limit'), 6, ['xmin' => 2, 'xmax' => 6]);
        PartSetting::select($part, 'layout', [
            'grid' => __('Grid'),
            'scroller' => __('Horizontal scroll'),
        ], 'grid', __('Layout'), 6);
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
