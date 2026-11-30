<?php

namespace Resources\Views\Segments;

use App\Models\Category;
use App\Models\Page;
use App\Models\Part;
use App\Support\PartSetting;

class TechHero
{
    public static function onAdd(?Part $part = null)
    {
        PartSetting::add($part, 'categories', 'CATEGORY_SET', Category::inRandomOrder()->limit(2)->pluck('id')->toArray(), __('Categories'), 12);
        PartSetting::add($part, 'pages', 'PAGE_SET', Page::where('status', 1)->inRandomOrder()->limit(5)->pluck('id')->toArray(), __('Pages'), 6);
    }

    public static function onRemove(?Part $part = null)
    {
    }

    public static function onMount(?Part $part = null)
    {
        return $part;
    }
}
