<?php

namespace Resources\Views\Segments;

use App\Models\Category;
use App\Models\Part;
use App\Models\Setting;
use App\Support\PartSetting;
use Illuminate\Support\Facades\File;

class PedramProducts
{
    public static function onAdd(?Part $part = null)
    {
        PartSetting::add($part, 'title', 'TEXT', 'My products', __('Title'), 12);
        PartSetting::add($part, 'color_bg', 'COLOR', gfx()['primary'] ?? null, __('Background color'), 4, ['name' => 'pedi-bg-color']);
        PartSetting::add($part, 'color_text', 'COLOR', getGrayscaleTextColor(gfx()['primary'] ?? null) ?? '#ffffff', __('Text color'), 4, ['name' => 'pedi-text-color']);
        PartSetting::add($part, 'category', 'CATEGORY', Category::first()?->id, __('Category'), 4);
        foreach (['1' => 'coin-left.png', '2' => 'gold-right.png'] as $index => $asset) {
            self::addImage($part, $index, $asset);
        }
    }

    public static function onRemove(?Part $part = null)
    {
        foreach (['1', '2'] as $index) {
            Setting::where('key', $part->area_name . '_' . $part->part . $index . '_png')->first()?->delete();
        }
    }

    public static function onMount(?Part $part = null)
    {
        return $part;
    }

    private static function addImage(Part $part, string $index, string $asset): void
    {
        $key = $part->area_name . '_' . $part->part . $index . '_png';
        if (!Setting::where('key', $key)->exists()) {
            $setting = new Setting();
            $setting->section = 'theme';
            $setting->key = $key;
            $setting->type = 'FILE';
            $setting->size = 6;
            $setting->title = $part->area_name . ' › ' . $part->part . ' › ' . __('Image');
            $setting->save();
        }
        $target = public_path('upload/images/') . $part->area_name . '.' . $part->part . $index . '.png';
        $source = __DIR__ . '/../../default-assets/' . $asset;
        if (!is_file($target) && is_file($source)) {
            File::copy($source, $target);
        }
    }
}
