<?php

namespace Resources\Views\Segments;

use App\Models\Group;
use App\Models\Part;
use App\Support\PartSetting;

class GradientGroupGrid
{
    public static function onAdd(?Part $part = null)
    {
        PartSetting::add($part, 'title', 'TEXT', 'Lorem ipsum', __('Title'), 12);
        PartSetting::add($part, 'subtitle', 'TEXT', 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. A adipisci aliquid aspernatur, commodi corporis cupiditate', __('Subtitle'), 12);
        PartSetting::add($part, 'group', 'GROUP', Group::first()?->id, __('Group'), 4);
        PartSetting::add($part, 'btn', 'TEXT', __('Read more'), __('Button text'), 4);
        PartSetting::add($part, 'color2', 'COLOR', '#3368ff', __('Gradient color') . ' 1', 3, ['name' => 'gradient-group-color2']);
        PartSetting::add($part, 'color1', 'COLOR', '#430392', __('Gradient color') . ' 2', 3, ['name' => 'gradient-group-color1']);
        PartSetting::add($part, 'deg', 'NUMBER', 45, __('Gradient angle'), 4, [
            'xmin' => 0,
            'xmax' => 360,
            'name' => 'gradient-group-deg',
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
