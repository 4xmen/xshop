<?php

namespace Resources\Views\Segments;

use App\Models\Part;
use App\Support\PartSetting;

class RandomProductsSlider
{
    public static function onAdd(?Part $part = null)
    {
        PartSetting::add($part, 'title', 'TEXT', 'Random slider', __('Title'), 6);
        PartSetting::add($part, 'limit', 'NUMBER', 10, __('Items count'), 6, ['xmin' => 5, 'xmax' => 20]);
    }

    public static function onRemove(?Part $part = null)
    {
    }

    public static function onMount(?Part $part = null)
    {
        return $part;
    }
}
