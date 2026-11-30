<?php

namespace Resources\Views\Segments;

use App\Models\Category;
use App\Models\Part;
use App\Support\PartSetting;

class TreeGridProducts
{
    public static function onAdd(?Part $part = null)
    {
        $category = Category::first()?->id;
        PartSetting::add($part, 'title', 'TEXT', 'Favorite products', __('Title'), 4);
        PartSetting::add($part, 'color', 'COLOR', '#273763', __('Background color'), 4, ['name' => 'three-main-bg-color']);
        PartSetting::add($part, 'category', 'CATEGORY', $category, __('Category'), 4);
        PartSetting::add($part, 'badgex', 'TEXT', '22%', __('Second badge text'), 3);
        PartSetting::add($part, 'gradx1', 'COLOR', '#FF7D33', __('Second gradient color 1'), 3, ['name' => 'three-main-bg-gx1']);
        PartSetting::add($part, 'gradx2', 'COLOR', '#FF971D', __('Second gradient color 2'), 3, ['name' => 'three-main-bg-gx2']);
        PartSetting::add($part, 'categoryx', 'CATEGORY', $category, __('Second category'), 3);
        PartSetting::add($part, 'badgey', 'TEXT', 'Sale', __('Third badge text'), 3);
        PartSetting::add($part, 'grady1', 'COLOR', '#3368ff', __('Third gradient color 1'), 3, ['name' => 'three-main-bg-gy1']);
        PartSetting::add($part, 'grady2', 'COLOR', '#430392', __('Third gradient color 2'), 3, ['name' => 'three-main-bg-gy2']);
        PartSetting::add($part, 'categoryy', 'CATEGORY', $category, __('Third category'), 3);
    }

    public static function onRemove(?Part $part = null)
    {
    }

    public static function onMount(?Part $part = null)
    {
        return $part;
    }
}
