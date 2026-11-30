<?php

namespace Resources\Views\Segments;

use App\Models\Group;
use App\Models\Part;
use App\Support\PartSetting;

class CurvePosts
{
    public static function onAdd(?Part $part = null)
    {
        PartSetting::add($part, 'title', 'TEXT', 'Lorem ipsum dolor sit amet', __('Title'), 4);
        PartSetting::add($part, 'group', 'GROUP', Group::first()?->id, __('Group'), 4);
        PartSetting::add($part, 'bg', 'COLOR', gfx()['secondary'] ?? null, __('Background'), 4, ['name' => 'curve-posts-slider-bg']);
    }

    public static function onRemove(?Part $part = null)
    {
    }

    public static function onMount(?Part $part = null)
    {
        return $part;
    }
}
