<?php

namespace Resources\Views\Segments;

use App\Models\Group;
use App\Models\Part;
use App\Support\PartSetting;

class GridGroup
{
    public static function onAdd(?Part $part = null)
    {
        PartSetting::add($part, 'title', 'TEXT', 'group set list', __('Title'), 6);
        PartSetting::add($part, 'groups', 'GROUP_SET', json_encode(Group::inRandomOrder()->limit(4)->pluck('id')->toArray()), __('Groups'), 6);
    }

    public static function onRemove(?Part $part = null)
    {
    }

    public static function onMount(?Part $part = null)
    {
        return $part;
    }
}
