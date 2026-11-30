<?php

namespace Resources\Views\Segments;

use App\Models\Part;
use App\Support\PartSetting;

class OtherFooter
{
    public static function onAdd(?Part $part = null)
    {
        if ($part === null) {
            return;
        }
        $lorem = 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Accusamus aliquid consequuntur culpa cupiditate dignissimos dolor doloremque error facilis ipsum iure officia quam qui, tempora! Fuga harum impedit iusto magnam veniam.';
        PartSetting::add($part, 'first', 'EDITOR', $lorem, __('First content'), 12);
        PartSetting::add($part, 'title', 'TEXT', 'Contact us', __('Title'), 6);
        PartSetting::add($part, 'dark', 'CHECKBOX', 0, __('Dark map'), 6);
        PartSetting::add($part, 'last', 'EDITOR', $lorem, __('Last content'), 12);
        PartSetting::add($part, 'loc', 'LOCATION', '35.83266,50.99155,13', __('Location'), 12);
    }

    public static function onRemove(?Part $part = null)
    {
    }

    public static function onMount(?Part $part = null)
    {
        return $part;
    }
}
