<?php

namespace Resources\Views\Segments;

use App\Models\Group;
use App\Models\Part;
use App\Support\PartSetting;

class PostIndexImage
{
    public static function onAdd(?Part $part = null)
    {
        PartSetting::add($part, 'group', 'GROUP', Group::first()?->id, __('Group'), 6);
        PartSetting::add($part, 'btn', 'TEXT', __('Find more'), __('Button text'), 6);
        PartSetting::add($part, 'title', 'TEXT', '', __('Title'), 6);
        PartSetting::add($part, 'limit', 'NUMBER', 4, __('Items count'), 6, ['xmin' => 1, 'xmax' => 12]);
        PartSetting::select($part, 'layout', [
            'grid' => __('Grid'),
            'overlay' => __('Overlay cards'),
            'list' => __('List'),
            'slider' => __('Slider'),
        ], 'grid', __('Layout'), 6);
        PartSetting::select($part, 'variant', [
            'default' => __('Default'),
            'surface' => __('Surface'),
        ], 'default', __('Background'), 6);
    }

    public static function onRemove(?Part $part = null)
    {
    }

    public static function onMount(?Part $part = null)
    {
        return $part;
    }
}
