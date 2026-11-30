<?php

namespace Resources\Views\Segments;

use App\Models\Group;
use App\Models\Part;
use App\Support\PartSetting;

class LongHeightPosts
{
    public static function onAdd(?Part $part = null)
    {
        PartSetting::add($part, 'group', 'GROUP', Group::first()?->id, __('Group'), 6);
        PartSetting::add($part, 'btn', 'TEXT', __('Find more'), __('Button text'), 6);
    }

    public static function onRemove(?Part $part = null)
    {
    }

    public static function onMount(?Part $part = null)
    {
        return $part;
    }
}
