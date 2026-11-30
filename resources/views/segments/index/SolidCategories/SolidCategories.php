<?php

namespace Resources\Views\Segments;

use App\Models\Category;
use App\Models\Part;
use App\Support\PartSetting;

class SolidCategories
{
    public static function onAdd(?Part $part = null)
    {
        PartSetting::add($part, 'categories', 'CATEGORY_SET', Category::inRandomOrder()->limit(4)->pluck('id')->toArray(), __('Categories'), 12);
    }

    public static function onRemove(?Part $part = null)
    {
    }

    public static function onMount(?Part $part = null)
    {
        return $part;
    }
}
