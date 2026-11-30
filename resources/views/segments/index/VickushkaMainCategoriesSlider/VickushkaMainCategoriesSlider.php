<?php

namespace Resources\Views\Segments;

use App\Models\Part;
use App\Support\PartSetting;

class VickushkaMainCategoriesSlider
{
    public static function onAdd(?Part $part = null)
    {
        PartSetting::add($part, 'title', 'TEXT', 'categories here', __('Title'), 6);
        PartSetting::add($part, 'color', 'COLOR', '#ebfebe', __('Background'), 6, ['name' => 'vicka-bg-color']);
    }

    public static function onRemove(?Part $part = null)
    {
    }

    public static function onMount(?Part $part = null)
    {
        return $part;
    }
}
