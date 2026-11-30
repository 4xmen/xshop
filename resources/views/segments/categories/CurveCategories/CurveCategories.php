<?php

namespace Resources\Views\Segments;

use App\Models\Category;
use App\Models\Part;
use App\Support\PartSetting;

class CurveCategories
{
    public static function onAdd(?Part $part = null)
    {
        PartSetting::add($part, 'title', 'TEXT', 'Lorem ipsum dolor sit amet', __('Title'), 4);
        PartSetting::add($part, 'category', 'CATEGORY', Category::first()?->id, __('Category'), 4);
        PartSetting::add($part, 'bg', 'COLOR', gfx()['secondary'] ?? '#ffffff', __('Background color'), 4, ['name' => 'curve-slider-bg']);
    }

    public static function onRemove(?Part $part = null)
    {
    }

    public static function onMount(?Part $part = null)
    {
        return $part;
    }
}
