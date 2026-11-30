<?php

namespace Resources\Views\Segments;

use App\Models\Part;
use App\Support\PartSetting;

class ProductKaren
{
    public static function onAdd(?Part $part = null)
    {
        PartSetting::add($part, 'bg', 'COLOR', '#ffffff', __('Tab background color'), 12, ['name' => 'karen-tab-bg-color']);
    }

    public static function onRemove(?Part $part = null)
    {
    }

    public static function onMount(?Part $part = null)
    {
        return $part;
    }
}
