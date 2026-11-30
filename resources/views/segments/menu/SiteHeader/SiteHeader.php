<?php

namespace Resources\Views\Segments;

use App\Models\Menu;
use App\Models\Part;
use App\Support\PartSetting;

class SiteHeader
{
    public static function onAdd(?Part $part = null)
    {
        if ($part === null) {
            return;
        }
        PartSetting::add($part, 'menu', 'MENU', Menu::first()?->id, __('Menu'), 6);
        PartSetting::select($part, 'variant', [
            'default' => __('Default'),
            'centered' => __('Centered'),
            'minimal' => __('Minimal'),
            'sidebar' => __('Sidebar'),
            'commerce' => __('Commerce'),
        ], 'default', __('Layout'), 6);
        PartSetting::select($part, 'logo', [
            'svg' => 'logo.svg',
            'png' => 'logo.png',
        ], 'svg', __('Logo'), 3);
        PartSetting::add($part, 'sticky', 'CHECKBOX', 1, __('Sticky header'), 3);
        PartSetting::add($part, 'search', 'CHECKBOX', 1, __('Show search'), 3);
        PartSetting::add($part, 'mega', 'CHECKBOX', 0, __('Mega menu'), 3);
        PartSetting::add($part, 'icons', 'CHECKBOX', 0, __('Show menu icons'), 3);
        PartSetting::add($part, 'social', 'CHECKBOX', 0, __('Show social links'), 3);
        PartSetting::add($part, 'cart_preview', 'CHECKBOX', 0, __('Cart preview'), 3);
        PartSetting::add($part, 'cta_title', 'TEXT', '', __('Link title'), 4);
        PartSetting::add($part, 'cta_link', 'TEXT', '', __('Link'), 4);
        PartSetting::add($part, 'cta_icon', 'ICON', '', __('Link icon'), 4);
        PartSetting::add($part, 'announcement', 'TEXT', '', __('Announcement'), 8);
        PartSetting::add($part, 'announcement_url', 'TEXT', '', __('Announcement link'), 4);
        PartSetting::add($part, 'text', 'EDITOR', '', __('Text'), 12);
    }

    public static function onRemove(?Part $part = null)
    {
    }

    public static function onMount(?Part $part = null)
    {
        return $part;
    }
}
