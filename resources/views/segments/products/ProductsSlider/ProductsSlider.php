<?php

namespace Resources\Views\Segments;

use App\Models\Category;
use App\Models\Part;
use App\Support\PartSetting;

class ProductsSlider
{
    public static function onAdd(?Part $part = null)
    {
        PartSetting::add($part, 'title', 'TEXT', 'Lorem ipsum dolor sit amet', __('Title'), 6);
        PartSetting::add($part, 'subtitle', 'TEXT', '', __('Subtitle'), 6);
        PartSetting::add($part, 'query', 'PRODUCT_QUERY', Category::first()?->id . ',id,DESC', __('Products'), 12);
        PartSetting::add($part, 'limit', 'NUMBER', 10, __('Items count'), 4);
        PartSetting::add($part, 'autoplay', 'CHECKBOX', 1, __('Autoplay'), 4);
        PartSetting::select($part, 'variant', [
            'surface' => __('Surface'),
            'default' => __('Default'),
        ], 'surface', __('Background'), 4);
    }

    public static function onRemove(?Part $part = null)
    {
    }

    public static function onMount(?Part $part = null)
    {
        return $part;
    }
}
