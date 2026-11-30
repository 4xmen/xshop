<?php

namespace Resources\Views\Segments;

use App\Models\Part;
use App\Models\Setting;
use Illuminate\Support\Facades\File;

class PreloaderImage
{
    public static function onAdd(?Part $part = null)
    {
        if (!Setting::where('key', 'PreloaderImage_gif')->exists()) {
            $setting = new Setting();
            $setting->key = 'PreloaderImage_gif';
            $setting->title = __('Preloader image');
            $setting->type = 'FILE';
            $setting->section = 'Theme';
            $setting->save();
        }
        $source = __DIR__ . '/assets/PreloaderImage.gif';
        if (is_file($source)) {
            File::ensureDirectoryExists(public_path('upload/images'));
            File::copy($source, public_path('upload/images/') . 'PreloaderImage.gif');
        }
    }

    public static function onRemove(?Part $part = null)
    {
        Setting::where('key', 'PreloaderImage_gif')->delete();
        File::delete(public_path('upload/images/') . 'PreloaderImage.gif');
    }

    public static function onMount(?Part $part = null)
    {
        return $part;
    }
}
