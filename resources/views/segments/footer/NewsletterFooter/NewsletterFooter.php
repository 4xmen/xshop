<?php

namespace Resources\Views\Segments;

use App\Models\Part;
use App\Models\Setting;
use App\Support\PartSetting;

class NewsletterFooter
{
    public static function onAdd(?Part $part = null)
    {
        if ($part === null) {
            return;
        }
        SiteFooter::onAdd($part);
        Setting::where('key', PartSetting::key($part, 'layout'))->delete();
        PartSetting::flush();
    }

    public static function onRemove(?Part $part = null)
    {
        SiteFooter::onRemove($part);
    }

    public static function onMount(?Part $part = null)
    {
        return $part;
    }
}
