<?php

namespace Resources\Views\Segments;

use App\Models\Category;
use App\Models\Part;
use App\Support\PartSetting;

class CategoriesGrid
{
    public static function onAdd(?Part $part = null)
    {
        PartSetting::add($part, 'title', 'TEXT', Category::first()?->name, __('Title'), 4);
        PartSetting::add($part, 'limit', 'NUMBER', '4', __('Items count'), 4, ['xmin' => 2, 'xmax' => 6]);
        PartSetting::add($part, 'category', 'CATEGORY', Category::first()?->id, __('Category'), 4);
        PartSetting::select($part, 'layout', [
            'grid' => __('Grid'),
            'slider' => __('Slider'),
            'logos' => __('Logos'),
        ], 'grid', __('Layout'), 4);
    }

    public static function onRemove(?Part $part = null)
    {
    }

    public static function onMount(?Part $part = null)
    {
        return $part;
    }
}
