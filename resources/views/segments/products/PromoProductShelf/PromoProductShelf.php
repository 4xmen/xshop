<?php

namespace Resources\Views\Segments;

use App\Models\Part;
use App\Models\Setting;
use App\Support\PartSetting;

class PromoProductShelf
{
    public static function onAdd(?Part $part = null)
    {
        if ($part === null) {
            return;
        }
        ProductShelf::onAdd($part);
        foreach (['layout', 'autoplay', 'tab_latest', 'tab_discounted', 'tab_bestselling', 'tab_rated', 'tab_popular'] as $name) {
            Setting::where('key', PartSetting::key($part, $name))->delete();
        }
    }

    public static function onRemove(?Part $part = null)
    {
        ProductShelf::onRemove($part);
    }

    public static function onMount(?Part $part = null)
    {
        return $part;
    }
}
