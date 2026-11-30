<?php

namespace Resources\Views\Segments;

use App\Models\Menu;
use App\Models\Part;
use App\Support\PartSetting;

class BahmanMenu
{
    public static function onAdd(?Part $part = null)
    {
        if ($part === null) {
            return;
        }
        PartSetting::add($part, 'menu', 'MENU', Menu::first()?->id, __('Menu'), 6);
        PartSetting::select($part, 'variant', [
            'bar' => __('Bar'),
            'sticky' => __('Sticky bar'),
            'floating' => __('Floating bar'),
        ], 'bar', __('Style'), 6);
    }

    public static function onRemove(?Part $part = null)
    {
    }

    public static function onMount(?Part $part = null)
    {
        return $part;
    }
}
