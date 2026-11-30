<?php

namespace Resources\Views\Segments;

use App\Models\Part;
use App\Models\Setting;
use App\Support\PartSetting;
use Illuminate\Support\Facades\File;

class SvgList
{
    public static function onAdd(?Part $part = null)
    {
        for ($i = 1; $i <= 4; $i++) {
            $key = $part->area_name . '_' . $part->part . $i . '_svg';
            if (!Setting::where('key', $key)->exists()) {
                $setting = new Setting();
                $setting->section = 'theme';
                $setting->key = $key;
                $setting->value = null;
                $setting->type = 'FILE';
                $setting->size = 12;
                $setting->title = $part->area_name . ' › ' . $part->part . ' › ' . __('Image') . ' ' . $i;
                $setting->save();
                PartSetting::flush();
            }

            $target = public_path('upload/images/') . $part->area_name . '.' . $part->part . $i . '.svg';
            if (!File::exists($target)) {
                File::copy(__DIR__ . '/../../default-assets/html.svg', $target);
            }

            PartSetting::add($part, 'title' . $i, 'TEXT', 'Title ' . $i, __('Title') . ' ' . $i, 6);
            PartSetting::add($part, 'link' . $i, 'TEXT', '/', __('Link') . ' ' . $i, 6);
        }
    }

    public static function onRemove(?Part $part = null)
    {
        for ($i = 1; $i <= 4; $i++) {
            Setting::where('key', $part->area_name . '_' . $part->part . $i . '_svg')->first()?->delete();
            File::delete(public_path('upload/images/') . $part->area_name . '.' . $part->part . $i . '.svg');
        }
    }

    public static function onMount(?Part $part = null)
    {
        return $part;
    }
}
