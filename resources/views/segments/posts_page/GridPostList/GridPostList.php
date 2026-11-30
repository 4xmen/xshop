<?php

namespace Resources\Views\Segments;

use App\Models\Part;
use App\Support\PartSetting;

class GridPostList
{
    public static function onAdd(?Part $part = null)
    {
        PartSetting::select($part, 'layout', [
            'grid' => __('Grid'),
            'list' => __('List'),
        ], 'grid', __('Layout'), 6);
        PartSetting::select($part, 'sidebar', [
            'none' => __('Without sidebar'),
            'start' => __('Sidebar at start'),
            'end' => __('Sidebar at end'),
        ], 'none', __('Sidebar position'), 6);
    }

    public static function onRemove(?Part $part = null)
    {
    }

    public static function onMount(?Part $part = null)
    {
        return $part;
    }
}
