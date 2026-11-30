<?php

namespace Resources\Views\Segments;

use App\Models\Part;
use App\Support\PartSetting;

class SubCategoriesGrid
{
    public static function onAdd(?Part $part = null)
    {
        PartSetting::add($part, 'title', 'TEXT', __('Sub categories'), __('Title'), 6);
        PartSetting::select($part, 'source', [
            'children' => __('Sub categories'),
            'parallel' => __('Parallel categories'),
        ], 'children', __('Source'), 6);
    }

    public static function onRemove(?Part $part = null)
    {
    }

    public static function onMount(?Part $part = null)
    {
        return $part;
    }
}
