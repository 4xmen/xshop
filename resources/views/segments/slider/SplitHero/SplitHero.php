<?php

namespace Resources\Views\Segments;

use App\Models\Part;
use App\Models\Setting;
use App\Support\PartSetting;

class SplitHero
{
    public static function onAdd(?Part $part = null)
    {
        if ($part === null) {
            return;
        }
        HeroSlider::onAdd($part);
        Setting::whereIn('key', [PartSetting::key($part, 'variant'), PartSetting::key($part, 'ratio')])->delete();
    }

    public static function onRemove(?Part $part = null)
    {
        HeroSlider::onRemove($part);
    }

    public static function onMount(?Part $part = null)
    {
        return $part;
    }
}
