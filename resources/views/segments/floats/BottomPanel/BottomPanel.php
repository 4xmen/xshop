<?php

namespace Resources\Views\Segments;

use App\Models\Menu;
use App\Models\Part;
use App\Support\PartSetting;

class BottomPanel
{
    public static function onAdd(?Part $part = null)
    {
        if ($part === null) {
            return;
        }
        PartSetting::add($part, 'menu', 'MENU', Menu::first()?->id, __('Menu'), 12);
        PartSetting::select($part, 'visibility', [
            'always' => __('All screens'),
            'mobile' => __('Mobile and tablet only'),
        ], 'always', __('Visibility'));
    }

    public static function onRemove(?Part $part = null)
    {
    }

    public static function onMount(?Part $part = null)
    {
        return $part;
    }
}
