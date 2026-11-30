<?php

namespace Resources\Views\Segments;

use App\Models\Part;
use App\Support\PartSetting;

class SimpleGoTop
{
    public static function onAdd(?Part $part = null)
    {
        if ($part === null) {
            return;
        }
        PartSetting::add($part, 'icon', 'ICON', 'ri-arrow-up-line', __('Icon'), 12);
    }

    public static function onRemove(?Part $part = null)
    {
    }

    public static function onMount(?Part $part = null)
    {
        return $part;
    }
}
