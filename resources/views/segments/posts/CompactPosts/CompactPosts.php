<?php

namespace Resources\Views\Segments;

use App\Models\Part;
use App\Models\Setting;
use App\Support\PartSetting;

class CompactPosts
{
    public static function onAdd(?Part $part = null)
    {
        if ($part === null) {
            return;
        }
        PostShelf::onAdd($part);
        Setting::whereIn('key', [PartSetting::key($part, 'layout'), PartSetting::key($part, 'autoplay')])->delete();
    }

    public static function onRemove(?Part $part = null)
    {
        PostShelf::onRemove($part);
    }

    public static function onMount(?Part $part = null)
    {
        return $part;
    }
}
