<?php

namespace Resources\Views\Segments;

use App\Models\Group;
use App\Models\Part;
use App\Support\PartSetting;

class BabaFooter
{
    public static function onAdd(?Part $part = null)
    {
        if ($part === null) {
            return;
        }
        $logo = '<li><img src="' . asset('assets/upload/logo.svg') . '" class="logo" alt="' . e(config('app.name')) . '" width="120" height="120" loading="lazy" decoding="async"></li>';
        PartSetting::add($part, 'images', 'EDITOR', '<ul>' . $logo . $logo . '</ul>', __('Images'), 12);
        PartSetting::add($part, 'text', 'EDITOR', 'ipsum dolor sit amet, consectetur adipisicing elit. A aperiam at eum, labore modi sed unde velit veniam voluptate voluptates. Excepturi molestiae mollitia nesciunt possimus. Animi autem beatae', __('Text'), 12);
        $group = Group::first()?->id;
        foreach ([1 => 'FAQ', 2 => 'About us', 3 => 'Other'] as $i => $title) {
            PartSetting::add($part, 'title' . $i, 'TEXT', $title, __('Title') . ' ' . $i, 6);
            PartSetting::add($part, 'group' . $i, 'GROUP', $group, __('Group') . ' ' . $i, 6);
        }
    }

    public static function onRemove(?Part $part = null)
    {
    }

    public static function onMount(?Part $part = null)
    {
        return $part;
    }
}
