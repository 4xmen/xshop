<?php

namespace Resources\Views\Segments;

use App\Models\Group;
use App\Models\Part;
use App\Support\PartSetting;

class PostsSlider
{
    public static function onAdd(?Part $part = null)
    {
        PartSetting::add($part, 'query', 'POST_QUERY', Group::first()?->id . ',id,DESC', __('Posts'), 6);
        PartSetting::add($part, 'title', 'TEXT', 'Lorem ipsum dolor sit amet', __('Title'), 6);
    }

    public static function onRemove(?Part $part = null)
    {
    }

    public static function onMount(?Part $part = null)
    {
        return $part;
    }
}
