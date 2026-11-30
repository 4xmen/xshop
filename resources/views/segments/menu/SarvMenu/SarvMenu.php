<?php

namespace Resources\Views\Segments;

use App\Models\Menu;
use App\Models\Part;
use App\Support\PartSetting;

class SarvMenu
{
    public static function onAdd(?Part $part = null)
    {
        if ($part === null) {
            return;
        }
        PartSetting::add($part, 'title', 'TEXT', __("Download app"), __('Link title'), 4);
        PartSetting::add($part, 'link', 'TEXT', __("link"), __('Link'), 4);
        PartSetting::add($part, 'icon', 'ICON', 'ri-mobile-download-line', __('Link icon'), 4);
        PartSetting::add($part, 'menu', 'MENU', Menu::first()?->id, __('Menu'), 4);
    }

    public static function onRemove(?Part $part = null)
    {
    }

    public static function onMount(?Part $part = null)
    {
        return $part;
    }
}
