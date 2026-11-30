<?php

namespace Resources\Views\Segments;

use App\Models\Group;
use App\Models\Part;
use App\Support\PartSetting;

class AuthorSlider
{
    public static function onAdd(?Part $part = null)
    {
        PartSetting::add($part, 'title', 'TEXT', 'Lorem ipsum dolor sit amet', __('Title'), 12);
        PartSetting::add($part, 'group', 'GROUP', Group::first()?->id, __('Group'), 6);
        PartSetting::add($part, 'color', 'COLOR', gfx()['secondary'] ?? null, __('Background'), 6, ['name' => 'author-slider-color']);
        PartSetting::add($part, 'color2', 'COLOR', gfx()['primary'] ?? null, __('Content background'), 6, ['name' => 'author-slider-color2']);
    }

    public static function onRemove(?Part $part = null)
    {
    }

    public static function onMount(?Part $part = null)
    {
        return $part;
    }
}
