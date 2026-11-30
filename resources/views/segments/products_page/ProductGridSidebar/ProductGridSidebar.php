<?php

namespace Resources\Views\Segments;

use App\Models\Part;
use App\Support\PartSetting;

class ProductGridSidebar
{
    public static function onAdd(?Part $part = null)
    {
        PartSetting::add($part, 'invert', 'CHECKBOX', 0, __('Invert sidebar position'), 6);
        PartSetting::select($part, 'layout', [
            'sidebar' => __('Sidebar'),
            'offcanvas' => __('Off-canvas filter'),
            'none' => __('No sidebar'),
        ], 'sidebar', __('Layout'), 6);
    }

    public static function onRemove(?Part $part = null)
    {
    }

    public static function onMount(?Part $part = null)
    {
        return $part;
    }
}
