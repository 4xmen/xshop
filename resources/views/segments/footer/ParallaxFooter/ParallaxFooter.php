<?php

namespace Resources\Views\Segments;

use App\Models\Group;
use App\Models\Part;
use App\Support\PartSetting;

class ParallaxFooter
{
    public static function onAdd(?Part $part = null)
    {
        if ($part === null) {
            return;
        }
        $lorem = 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Accusamus aliquid consequuntur culpa cupiditate dignissimos dolor doloremque error facilis ipsum iure officia quam qui, tempora! Fuga harum impedit iusto magnam veniam.';
        PartSetting::add($part, 'text', 'LONGTEXT', $lorem, __('Main text'), 12);
        PartSetting::add($part, 'title2', 'TEXT', 'FAQ', __('Title 2'), 6);
        PartSetting::add($part, 'group', 'GROUP', Group::first()?->id, __('Group'), 6);
        PartSetting::add($part, 'last', 'EDITOR', $lorem, __('Last content'), 12);
    }

    public static function onRemove(?Part $part = null)
    {
    }

    public static function onMount(?Part $part = null)
    {
        return $part;
    }
}
