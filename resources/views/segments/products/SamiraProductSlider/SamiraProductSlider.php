<?php

namespace Resources\Views\Segments;

use App\Models\Category;
use App\Models\Part;
use App\Support\PartSetting;

class SamiraProductSlider
{
    public static function onAdd(?Part $part = null)
    {
        PartSetting::add($part, 'title', 'TEXT', 'Lorem ipsum dolor sit amet', __('Title'), 6);
        PartSetting::add($part, 'category', 'CATEGORY', Category::first()?->id, __('Category'), 3);
        PartSetting::add($part, 'limit', 'NUMBER', 4, __('Items count'), 3, ['xmin' => 4, 'xmax' => 12]);
    }

    public static function onRemove(?Part $part = null)
    {
    }

    public static function onMount(?Part $part = null)
    {
        return $part;
    }
}
