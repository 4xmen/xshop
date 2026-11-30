<?php

namespace Resources\Views\Segments;

use App\Models\Part;
use App\Support\PartSetting;
use Illuminate\Support\Facades\File;

class SinaTextBg
{
    public static function onAdd(?Part $part = null)
    {
        PartSetting::add($part, 'text', 'EDITOR', 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Accusamus aliquid consequuntur culpa cupiditate dignissimos dolor doloremque error facilis ipsum iure officia quam qui, tempora! Fuga harum impedit iusto magnam veniam.', __('Main text'), 12);
        PartSetting::add($part, 'jpg', 'FILE', null, __('Image'), 12);
        PartSetting::add($part, 'btn', 'TEXT', 'Shop', __('Button text'), 6);
        $link = PartSetting::add($part, 'link', 'TEXT', config('app.url'), __('Button link'), 6);
        if ($link !== null) {
            $link->ltr = true;
            $link->save();
        }

        $target = public_path('upload/images/') . $part->area_name . '.' . $part->part . '.jpg';
        if (!File::exists($target)) {
            File::copy(__DIR__ . '/../../default-assets/bg-girl.jpg', $target);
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
