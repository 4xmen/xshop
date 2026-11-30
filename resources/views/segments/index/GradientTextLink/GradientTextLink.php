<?php

namespace Resources\Views\Segments;

use App\Models\Part;
use App\Support\PartSetting;

class GradientTextLink
{
    public static function onAdd(?Part $part = null)
    {
        PartSetting::add($part, 'title', 'TEXT', 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. A adipisci aliquid aspernatur, commodi corporis cupiditate', __('Title'), 12);
        PartSetting::add($part, 'btn', 'TEXT', 'Shop', __('Button text'), 4);
        $link = PartSetting::add($part, 'link', 'TEXT', config('app.url'), __('Button link'), 4);
        if ($link !== null) {
            $link->ltr = true;
            $link->save();
        }
        PartSetting::add($part, 'deg', 'NUMBER', 45, __('Gradient angle'), 4, [
            'xmin' => 0,
            'xmax' => 360,
            'name' => 'gradient-text-link-deg',
            'suffix' => 'deg',
        ]);
    }

    public static function onRemove(?Part $part = null)
    {
    }

    public static function onMount(?Part $part = null)
    {
        return $part;
    }
}
