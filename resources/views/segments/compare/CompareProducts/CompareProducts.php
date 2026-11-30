<?php

namespace Resources\Views\Segments;

use App\Models\Part;
use App\Support\PartSetting;

class CompareProducts
{
    public static function onAdd(?Part $part = null)
    {
        PartSetting::add($part, 'color', 'COLOR', '#ffffff', __('Table background color'), 12, ['name' => 'compare-bg']);
    }

    public static function onRemove(?Part $part = null)
    {
    }

    public static function onMount(?Part $part = null)
    {
        return $part;
    }
}
