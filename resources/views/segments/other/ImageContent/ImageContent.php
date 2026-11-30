<?php

namespace Resources\Views\Segments;

use App\Models\Part;
use App\Support\PartSetting;
use Illuminate\Support\Facades\File;

class ImageContent
{
    public static function onAdd(?Part $part = null)
    {
        PartSetting::add($part, 'jpg', 'FILE', null, __('Image'), 6);
        $target = public_path('upload/images/') . $part->area_name . '.' . $part->part . '.jpg';
        if (!File::exists($target)) {
            File::copy(__DIR__ . '/../../default-assets/bg.jpg', $target);
        }
        PartSetting::add($part, 'title', 'TEXT', 'Title of the parallax', __('Title'), 6);
        PartSetting::add($part, 'subtitle', 'EDITOR', '<p> Lorem ipsum dolor sit amet, consectetur adipisicing elit. Corporis dolor enim reprehenderit.</p>', __('Subtitle'), 12);
        PartSetting::add($part, 'btn', 'TEXT', __('Products'), __('Button text'), 4);
        PartSetting::add($part, 'link', 'TEXT', '/', __('Button link'), 4);
        PartSetting::add($part, 'color', 'COLOR', '#ffffff', __('Text color'), 4, ['name' => 'image-content-color']);
        PartSetting::select($part, 'align', [
            'center' => __('Center'),
            'start' => __('Start'),
        ], 'center', __('Align'), 6);
        PartSetting::select($part, 'height', [
            'medium' => __('Medium'),
            'compact' => __('Compact'),
            'tall' => __('Tall'),
        ], 'medium', __('Height'), 6);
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
