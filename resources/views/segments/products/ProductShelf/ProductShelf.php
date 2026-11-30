<?php

namespace Resources\Views\Segments;

use App\Models\Category;
use App\Models\Part;
use App\Support\PartSetting;

class ProductShelf
{
    public static function onAdd(?Part $part = null)
    {
        if ($part === null) {
            return;
        }
        PartSetting::add($part, 'title', 'TEXT', __('Products'), __('Title'), 6);
        PartSetting::add($part, 'subtitle', 'TEXT', '', __('Subtitle'), 6);
        PartSetting::select($part, 'source', [
            'latest' => __('Newest'),
            'category' => __('Category'),
            'discounted' => __('Discounted'),
            'popular' => __('Most visits'),
            'bestselling' => __('Best selling'),
            'rated' => __('Top rated'),
            'random' => __('Random'),
        ], 'latest', __('Source'), 4);
        PartSetting::add($part, 'category', 'CATEGORY', Category::first()?->id, __('Category'), 4);
        PartSetting::add($part, 'limit', 'NUMBER', 8, __('Items count'), 4);
        PartSetting::select($part, 'layout', [
            'grid' => __('Grid'),
            'scroller' => __('Horizontal scroll'),
            'slider' => __('Slider'),
            'tabs' => __('Tabs'),
            'promo' => __('Promo tile'),
        ], 'grid', __('Layout'), 4);
        PartSetting::select($part, 'columns', [
            '4' => '4',
            '5' => '5',
        ], '4', __('Columns on wide screens'), 4);
        PartSetting::add($part, 'autoplay', 'CHECKBOX', 1, __('Autoplay'), 4);
        PartSetting::select($part, 'variant', [
            'default' => __('Default'),
            'surface' => __('Surface'),
        ], 'default', __('Background'), 4);
        PartSetting::add($part, 'tab_latest', 'CHECKBOX', 1, __('Tab: newest'), 3);
        PartSetting::add($part, 'tab_discounted', 'CHECKBOX', 1, __('Tab: discounted'), 3);
        PartSetting::add($part, 'tab_bestselling', 'CHECKBOX', 1, __('Tab: best selling'), 3);
        PartSetting::add($part, 'tab_rated', 'CHECKBOX', 1, __('Tab: top rated'), 3);
        PartSetting::add($part, 'tab_popular', 'CHECKBOX', 0, __('Tab: most visits'), 3);
        PartSetting::add($part, 'promo_title', 'TEXT', __('Special offers'), __('Promo title'), 6);
        PartSetting::add($part, 'promo_text', 'TEXT', __('Hand-picked products at better prices, for a limited time.'), __('Promo text'), 6);
        PartSetting::add($part, 'promo_label', 'TEXT', __('Shop now'), __('Promo button label'), 4);
        PartSetting::add($part, 'promo_url', 'TEXT', '', __('Promo button link'), 4);
        PartSetting::add($part, 'promo_image', 'CHECKBOX', 1, __('Show promo image'), 4);
        PartSetting::add($part, 'webp', 'FILE', null, __('Promo image'), 12);
    }

    public static function onRemove(?Part $part = null)
    {
    }

    public static function onMount(?Part $part = null)
    {
        return $part;
    }
}
