<?php

namespace Resources\Views\Segments;

use App\Models\Part;
use App\Support\PartSetting;
use Illuminate\Support\Facades\File;

class ParallaxShort
{
    public static function onAdd(?Part $part = null)
    {
        PartSetting::add($part, 'jpg', 'FILE', null, __('Image'), 6);
        $target = public_path('upload/images/') . $part->area_name . '.' . $part->part . '.jpg';
        if (!File::exists($target)) {
            File::copy(__DIR__ . '/../../default-assets/bg.jpg', $target);
        }
        PartSetting::add($part, 'title', 'TEXT', 'Title of the parallax', __('Title'), 6);
        PartSetting::add($part, 'subtitle', 'TEXT', 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Corporis dolor enim reprehenderit.', __('Subtitle'), 12);
        PartSetting::select($part, 'height', [
            'short' => __('Short'),
            'medium' => __('Medium'),
            'tall' => __('Tall'),
        ], 'short', __('Height'), 6);
        PartSetting::select($part, 'align', [
            'start' => __('Start'),
            'center' => __('Center'),
        ], 'start', __('Align'), 6);
    }

    public static function onRemove(?Part $part = null)
    {
        File::delete(public_path('upload/images/') . $part->area_name . '.' . $part->part . '.jpg');
    }

    public static function onMount(?Part $part = null)
    {
        return $part;
    }
}
