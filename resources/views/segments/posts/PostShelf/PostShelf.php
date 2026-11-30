<?php

namespace Resources\Views\Segments;

use App\Models\Part;
use App\Support\PartSetting;

class PostShelf
{
    public static function onAdd(?Part $part = null)
    {
        if ($part === null) {
            return;
        }
        PartSetting::add($part, 'title', 'TEXT', __('Latest posts'), __('Title'), 6);
        PartSetting::add($part, 'subtitle', 'TEXT', '', __('Subtitle'), 6);
        PartSetting::add($part, 'query', 'POST_QUERY', '0,id,DESC', __('Posts'), 12);
        PartSetting::add($part, 'limit', 'NUMBER', 6, __('Items count'), 6, ['xmin' => 1, 'xmax' => 12]);
        PartSetting::select($part, 'layout', [
            'grid' => __('Grid'),
            'featured' => __('Featured'),
            'list' => __('List'),
            'slider' => __('Slider'),
            'magazine' => __('Magazine'),
            'compact' => __('Compact'),
        ], 'grid', __('Layout'), 6);
        PartSetting::select($part, 'variant', [
            'default' => __('Default'),
            'surface' => __('Surface'),
        ], 'default', __('Background'), 6);
        PartSetting::add($part, 'btn', 'TEXT', __('View all'), __('Link text'), 6);
        PartSetting::add($part, 'autoplay', 'CHECKBOX', 0, __('Autoplay'), 6);
    }

    public static function onRemove(?Part $part = null)
    {
    }

    public static function onMount(?Part $part = null)
    {
        return $part;
    }
}
