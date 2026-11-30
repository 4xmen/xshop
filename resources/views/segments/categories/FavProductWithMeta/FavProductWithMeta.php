<?php

namespace Resources\Views\Segments;

use App\Models\Category;
use App\Models\Part;
use App\Models\Setting;
use App\Support\PartSetting;

class FavProductWithMeta
{
    public static function onAdd(?Part $part = null)
    {
        PartSetting::add($part, 'title', 'TEXT', 'Fav product', __('Title'), 6);
        $key = $part->area_name . '_' . $part->part;
        if (!Setting::where('key', $key)->exists()) {
            $setting = new Setting();
            $setting->section = 'theme';
            $setting->key = $key;
            $setting->value = Category::first()?->id;
            $setting->type = 'CATEGORY';
            $setting->size = 6;
            $setting->title = __('Category');
            $setting->save();
        }
    }

    public static function onRemove(?Part $part = null)
    {
        Setting::where('key', $part->area_name . '_' . $part->part)->first()?->delete();
    }

    public static function onMount(?Part $part = null)
    {
        return $part;
    }
}
