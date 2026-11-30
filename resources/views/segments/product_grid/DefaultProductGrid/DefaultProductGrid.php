<?php

namespace Resources\Views\Segments;

use App\Models\Part;
use App\Support\PartSetting;

class DefaultProductGrid
{
    public static function onAdd(?Part $part = null)
    {
        if ($part === null) {
            return;
        }
        $variants = [
            'default' => __('Vertical'),
            'horizontal' => __('Horizontal'),
            'minimal' => __('Minimal'),
            'boxed' => __('Boxed'),
            'editorial' => __('Editorial'),
        ];
        PartSetting::select($part, 'variant', $variants, 'default', __('Card layout'), 6);
        PartSetting::add($part, 'hover_image', 'CHECKBOX', '0', __('Show second image on hover'), 6);
        PartSetting::add($part, 'show_category', 'CHECKBOX', '1', __('Show category'), 6);
    }

    public static function onRemove(?Part $part = null)
    {
    }

    public static function onMount(?Part $part = null)
    {
        return $part;
    }
}
