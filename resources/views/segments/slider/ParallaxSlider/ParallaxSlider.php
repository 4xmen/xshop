<?php

namespace Resources\Views\Segments;

use App\Models\Part;

class ParallaxSlider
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
