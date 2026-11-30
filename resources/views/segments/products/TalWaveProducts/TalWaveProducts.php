<?php

namespace Resources\Views\Segments;

use App\Models\Category;
use App\Models\Part;
use App\Support\PartSetting;

class TalWaveProducts
{
    public static function onAdd(?Part $part = null)
    {
        PartSetting::add($part, 'title', 'TEXT', 'Our products', __('Title'), 12);
        PartSetting::add($part, 'color_bg', 'COLOR', gfx()['primary'] ?? null, __('Background color'), 4, ['name' => 'tal-bg-color']);
        PartSetting::add($part, 'color_text', 'COLOR', getGrayscaleTextColor(gfx()['primary'] ?? null) ?? '#ffffff', __('Text color'), 4, ['name' => 'tal-text-color']);
        PartSetting::add($part, 'category', 'CATEGORY', Category::first()?->id, __('Category'), 4);
        PartSetting::select($part, 'layout', [
            'cards' => __('Cards'),
            'list' => __('List'),
        ], 'cards', __('Layout'), 6);
        PartSetting::add($part, 'limit', 'NUMBER', 4, __('Items count'), 6);
    }

    public static function onRemove(?Part $part = null)
    {
    }

    public static function onMount(?Part $part = null)
    {
        return $part;
    }
}
