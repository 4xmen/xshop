<?php

namespace Resources\Views\Segments;

use App\Models\Part;
use App\Support\PartSetting;

class ModernSlider
{
    public static function onAdd(?Part $part = null)
    {
        if ($part === null) {
            return;
        }
        HeroSlider::addSlideData($part, [
            'btn' => 'View offer',
            'link' => '/',
            'subtitle' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. A adipisci aliquid aspernatur, commodi corporis cupiditate',
        ]);
        PartSetting::select($part, 'variant', [
            'modern' => __('Modern'),
            'caption' => __('Caption'),
            'split' => __('Split'),
            'parallax' => __('Parallax'),
        ], 'modern', __('Layout'), 6);
        PartSetting::add($part, 'autoplay', 'CHECKBOX', 1, __('Autoplay'), 6);
    }

    public static function onRemove(?Part $part = null)
    {
        if ($part === null) {
            return;
        }
        HeroSlider::removeSlideData($part, ['btn', 'link', 'subtitle']);
    }

    public static function onMount(?Part $part = null)
    {
        return $part;
    }
}
