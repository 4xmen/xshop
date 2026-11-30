<?php

namespace Resources\Views\Segments;

use App\Models\Part;
use App\Support\PartSetting;

class LittleFooter
{
    public static function onAdd(?Part $part = null)
    {
        if ($part === null) {
            return;
        }
        PartSetting::add($part, 'text', 'EDITOR', 'A usually green, flattened, lateral structure attached to a stem and functioning as a principal organ of photosynthesis and transpiration in most plants.', __('Text'), 12);
    }

    public static function onRemove(?Part $part = null)
    {
    }

    public static function onMount(?Part $part = null)
    {
        return $part;
    }
}
