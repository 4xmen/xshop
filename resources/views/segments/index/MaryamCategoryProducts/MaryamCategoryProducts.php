<?php

namespace Resources\Views\Segments;

use App\Models\Category;
use App\Models\Part;
use App\Support\PartSetting;

class MaryamCategoryProducts
{
    public static function onAdd(?Part $part = null)
    {
        PartSetting::add($part, 'title', 'TEXT', 'Another products', __('Title'), 12);
        PartSetting::add($part, 'color_bg', 'COLOR', '#1c213a', __('Background'), 4, ['name' => 'maryam-bg-color']);
        PartSetting::add($part, 'color_text', 'COLOR', '#ffae00', __('Text color'), 4, ['name' => 'maryam-text-color']);
        PartSetting::add($part, 'category', 'CATEGORY', Category::first()?->id, __('Category'), 4);
    }

    public static function onRemove(?Part $part = null)
    {
    }

    public static function onMount(?Part $part = null)
    {
        return $part;
    }
}
