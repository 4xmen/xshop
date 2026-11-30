<?php

namespace Resources\Views\Segments;

use App\Models\Menu;
use App\Models\Part;
use App\Support\PartSetting;

class HomayonMenu
{
    public static function onAdd(?Part $part = null)
    {
        if ($part === null) {
            return;
        }
        PartSetting::add($part, 'title', 'TEXT', __("Shop"), __('Button title'), 4);
        PartSetting::add($part, 'menu', 'MENU', Menu::first()?->id, __('Menu'), 4);
        PartSetting::add($part, 'btn', 'CHECKBOX', 1, __('Show shop button'), 4);
    }

    public static function onRemove(?Part $part = null)
    {
    }

    public static function onMount(?Part $part = null)
    {
        return $part;
    }
}
