<?php

namespace Resources\Views\Segments;

use App\Models\Part;
use App\Support\PartSetting;

class ParallelCategoriesGrid
{
    public static function onAdd(?Part $part = null)
    {
        PartSetting::add($part, 'title', 'TEXT', 'Main categories', __('Title'), 4);
    }

    public static function onRemove(?Part $part = null)
    {
    }

    public static function onMount(?Part $part = null)
    {
        return $part;
    }
}
