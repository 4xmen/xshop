<?php

namespace Resources\Views\Segments;

use App\Models\Part;
use App\Support\PartSetting;

class MainCategoriesIcon
{
    public static function onAdd(?Part $part = null)
    {
        PartSetting::add($part, 'bg', 'COLOR', '#ffffff', __('Background'), 4, ['name' => 'cat-icon-bg']);
        PartSetting::add($part, 'box', 'COLOR', gfx()['primary'] ?? null, __('Box color'), 4, ['name' => 'cat-icon-box']);
        PartSetting::add($part, 'text', 'COLOR', getGrayscaleTextColor(gfx()['primary'] ?? null) ?? '#ffffff', __('Text color'), 4, ['name' => 'cat-icon-text']);
        PartSetting::add($part, 'title', 'TEXT', 'Lorem ipsum dolor sit amet', __('Title'), 6);
        PartSetting::add($part, 'limit', 'NUMBER', '4', __('Items count'), 6, ['xmin' => 4, 'xmax' => 12]);
    }

    public static function onRemove(?Part $part = null)
    {
    }

    public static function onMount(?Part $part = null)
    {
        return $part;
    }
}
