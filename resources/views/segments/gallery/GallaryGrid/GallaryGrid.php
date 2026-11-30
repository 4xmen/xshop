<?php

namespace Resources\Views\Segments;

use App\Models\Part;
use App\Support\PartSetting;

class GallaryGrid
{
    public static function onAdd(?Part $part = null)
    {
        PartSetting::select($part, 'layout', [
            'grid' => __('Grid'),
            'featured' => __('Featured first image'),
            'showcase' => __('Showcase'),
        ], 'grid', __('Layout'), 6);
        PartSetting::add($part, 'show_title', 'CHECKBOX', '1', __('Show title'), 6);
    }

    public static function onRemove(?Part $part = null)
    {
    }

    public static function onMount(?Part $part = null)
    {
        return $part;
    }
}
