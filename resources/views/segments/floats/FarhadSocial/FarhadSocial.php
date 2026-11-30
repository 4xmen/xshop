<?php

namespace Resources\Views\Segments;

use App\Models\Part;
use App\Support\PartSetting;

class FarhadSocial
{
    public static function onAdd(?Part $part = null)
    {
        if ($part === null) {
            return;
        }
        PartSetting::select($part, 'layout', [
            'dial' => __('Floating button'),
            'bar' => __('Side bar on desktop'),
        ], 'dial', __('Layout'));
    }

    public static function onRemove(?Part $part = null)
    {
    }

    public static function onMount(?Part $part = null)
    {
        return $part;
    }
}
