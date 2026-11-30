<?php

namespace Resources\Views\Segments;

use App\Models\Page;
use App\Models\Part;
use App\Support\PartSetting;

class UnrealFooter
{
    public static function onAdd(?Part $part = null)
    {
        if ($part === null) {
            return;
        }
        $lorem = 'ipsum dolor sit amet, consectetur adipisicing elit. A aperiam at eum, labore modi sed unde velit veniam voluptate voluptates. Excepturi molestiae mollitia nesciunt possimus. Animi autem beatae';
        PartSetting::add($part, 'text', 'EDITOR', $lorem, __('Main text'), 12);
        PartSetting::add($part, 'contact', 'EDITOR', $lorem, __('Contact text'), 12);
        PartSetting::add($part, 'main_title', 'TEXT', 'Feel free to contact us', __('Main title'), 6);
        PartSetting::add($part, 'main_link', 'TEXT', '/contact-us', __('Main title link'), 6);
        PartSetting::add($part, 'sub_title', 'TEXT', 'Benefit posts', __('Sub title'), 6);
        PartSetting::add($part, 'pages', 'PAGE_SET', json_encode(Page::where('status', 1)->inRandomOrder()->limit(5)->pluck('id')->toArray()), __('Pages'), 6);
    }

    public static function onRemove(?Part $part = null)
    {
    }

    public static function onMount(?Part $part = null)
    {
        return $part;
    }
}
