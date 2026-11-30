<?php

namespace Resources\Views\Segments;

use App\Models\Category;
use App\Models\Part;
use App\Support\PartSetting;
use Illuminate\Support\Facades\File;

class NataliaCategories
{
    public static function onAdd(?Part $part = null)
    {
        PartSetting::add($part, 'category', 'CATEGORY', Category::first()?->id, __('Category'), 6);
        PartSetting::add($part, 'title', 'TEXT', 'Modern categories', __('Title'), 6);
        PartSetting::add($part, 'subtitle', 'TEXT', 'Lorem ipsum dolor sit amet, consectetur adipisicing elit', __('Subtitle'), 12);
        PartSetting::add($part, 'webp', 'FILE', null, __('Image'), 12);

        $target = public_path('upload/images/') . $part->area_name . '.' . $part->part . '.webp';
        if (!File::exists($target)) {
            File::copy(__DIR__ . '/../../default-assets/woman-transparent.webp', $target);
        }
    }

    public static function onRemove(?Part $part = null)
    {
    }

    public static function onMount(?Part $part = null)
    {
        return $part;
    }
}
