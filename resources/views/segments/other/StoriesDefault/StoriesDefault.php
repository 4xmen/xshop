<?php

namespace Resources\Views\Segments;

use App\Models\Part;
use App\Support\PartSetting;

class StoriesDefault
{
    public static function onAdd(?Part $part = null)
    {
        PartSetting::add($part, 'timeout', 'NUMBER', '10', __('Time out (seconds)'), 10, ['xmin' => 3, 'xmax' => 30]);
        PartSetting::add($part, 'title', 'TEXT', 'Story title', __('Title'), 6);
        PartSetting::add($part, 'link', 'TEXT', '#', __('Link'), 6);
    }

    public static function onRemove(?Part $part = null)
    {
    }

    public static function onMount(?Part $part = null)
    {
        return $part;
    }
}
