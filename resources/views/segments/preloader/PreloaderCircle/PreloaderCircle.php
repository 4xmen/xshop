<?php

namespace Resources\Views\Segments;

use App\Models\Part;
use App\Support\PartSetting;

class PreloaderCircle
{
    public static function onAdd(?Part $part = null)
    {
        if ($part === null) {
            return;
        }
        PartSetting::select($part, 'variant', [
            'circle' => __('Circle'),
            'line' => __('Top line'),
        ], 'circle', __('Style'));
    }

    public static function onRemove(?Part $part = null)
    {
    }

    public static function onMount(?Part $part = null)
    {
        return $part;
    }
}
