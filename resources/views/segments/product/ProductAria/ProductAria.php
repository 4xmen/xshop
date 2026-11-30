<?php

namespace Resources\Views\Segments;

use App\Models\Part;
use App\Support\PartSetting;

class ProductAria
{
    public static function onAdd(?Part $part = null)
    {
        PartSetting::select($part, 'layout', [
            'accordion' => __('Accordion'),
            'tabs' => __('Tabs'),
            'stacked' => __('Stacked with image grid'),
        ], 'accordion', __('Details layout'), 6);
    }

    public static function onRemove(?Part $part = null)
    {
    }

    public static function onMount(?Part $part = null)
    {
        return $part;
    }
}
