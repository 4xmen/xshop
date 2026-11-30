<?php

namespace Resources\Views\Segments;

use App\Models\Part;
use App\Support\PartSetting;

class SupporterBox
{
    public static function onAdd(?Part $part = null)
    {
        PartSetting::add($part, 'title', 'TEXT', 'Open now · replies in about 2 min', __('Status text'), 12);
        PartSetting::add($part, 'text', 'EDITOR', '<h2>Real people in xShop, ready when you are.</h2><p> Lorem ipsum dolor sit amet, consectetur adipisicing elit. Corporis dolor enim reprehenderit.</p>', __('Text'), 12);
        PartSetting::add($part, 'link1', 'TEXT', '#', __('Link') . ' 1', 4);
        PartSetting::add($part, 'title1', 'TEXT', 'Live chat', __('Title') . ' 1', 4);
        PartSetting::add($part, 'subtitle1', 'TEXT', '24/7 online chat available', __('Subtitle') . ' 1', 4);
        PartSetting::add($part, 'link2', 'TEXT', '#', __('Link') . ' 2', 4);
        PartSetting::add($part, 'title2', 'TEXT', 'xshop service', __('Title') . ' 2', 4);
        PartSetting::add($part, 'subtitle2', 'TEXT', 'maybe address here ;)', __('Subtitle') . ' 2', 4);
        PartSetting::add($part, 'subtitle3', 'TEXT', 'tel support subtitle', __('Subtitle') . ' 3', 6);
        PartSetting::add($part, 'subtitle4', 'TEXT', 'email support subtitle here', __('Subtitle') . ' 4', 6);
        PartSetting::select($part, 'style', [
            'dark' => __('Dark'),
            'primary' => __('Primary'),
            'surface' => __('Surface'),
        ], 'dark', __('Style'), 6);
    }

    public static function onRemove(?Part $part = null)
    {
    }

    public static function onMount(?Part $part = null)
    {
        return $part;
    }
}
