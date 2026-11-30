<?php

namespace Resources\Views\Segments;

use App\Models\Part;
use App\Models\Setting;
use App\Support\PartSetting;

class TabbedProductShelf
{
    public static function onAdd(?Part $part = null)
    {
        if ($part === null) {
            return;
        }
        ProductShelf::onAdd($part);
        foreach (['layout', 'source', 'category', 'autoplay', 'promo_title', 'promo_text', 'promo_label', 'promo_url', 'promo_image', 'webp'] as $name) {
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
