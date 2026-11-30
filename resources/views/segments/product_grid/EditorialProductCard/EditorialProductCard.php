<?php

namespace Resources\Views\Segments;

use App\Models\Part;
use App\Models\Setting;
use App\Support\PartSetting;

class EditorialProductCard
{
    public static function onAdd(?Part $part = null)
    {
        if ($part === null) {
            return;
        }
        DefaultProductGrid::onAdd($part);
        Setting::where('key', PartSetting::key($part, 'variant'))->delete();
    }

    public static function onRemove(?Part $part = null)
    {
        DefaultProductGrid::onRemove($part);
    }

    public static function onMount(?Part $part = null)
    {
        return $part;
    }
}
