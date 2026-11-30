<?php

namespace Resources\Views\Segments;

use App\Models\Group;
use App\Models\Part;
use App\Support\PartSetting;

class SimpleFooter
{
    public static function onAdd(?Part $part = null)
    {
        if ($part === null) {
            return;
        }
        $group = Group::first()?->id;
        PartSetting::add($part, 'title1', 'TEXT', 'FAQ', __('Title 1'), 6);
        PartSetting::add($part, 'group1', 'GROUP', $group, __('Group 1'), 6);
        PartSetting::add($part, 'title2', 'TEXT', 'FAQ', __('Title 2'), 6);
        PartSetting::add($part, 'group2', 'GROUP', $group, __('Group 2'), 6);
        PartSetting::add($part, 'last', 'EDITOR', 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Accusamus aliquid consequuntur culpa cupiditate dignissimos dolor doloremque error facilis ipsum iure officia quam qui, tempora! Fuga harum impedit iusto magnam veniam.', __('Last content'), 12);
    }

    public static function onRemove(?Part $part = null)
    {
    }

    public static function onMount(?Part $part = null)
    {
        return $part;
    }
}
