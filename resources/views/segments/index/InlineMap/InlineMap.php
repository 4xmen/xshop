<?php

namespace Resources\Views\Segments;

use App\Models\Part;
use App\Support\PartSetting;

class InlineMap
{
    public static function onAdd(?Part $part = null)
    {
        PartSetting::add($part, 'loc', 'LOCATION', '35.83266,50.99155,13', __('Location'), 12);
        PartSetting::add($part, 'title', 'TEXT', '', __('Title'), 12);
        $link = PartSetting::add($part, 'link', 'TEXT', '', __('Link'), 6);
        if ($link !== null) {
            $link->ltr = true;
            $link->save();
        }
        PartSetting::add($part, 'dark', 'CHECKBOX', 0, __('Dark mode'), 6);
    }

    public static function onRemove(?Part $part = null)
    {
    }

    public static function onMount(?Part $part = null)
    {
        return $part;
    }
}
