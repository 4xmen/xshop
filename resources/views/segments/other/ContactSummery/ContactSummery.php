<?php

namespace Resources\Views\Segments;

use App\Models\Part;
use App\Support\PartSetting;
use Illuminate\Support\Facades\File;

class ContactSummery
{
    public static function onAdd(?Part $part = null)
    {
        PartSetting::add($part, 'jpg', 'FILE', null, __('Image'), 6);
        $target = public_path('upload/images/') . $part->area_name . '.' . $part->part . '.jpg';
        if (!File::exists($target)) {
            File::copy(__DIR__ . '/../../default-assets/bg.jpg', $target);
        }
        PartSetting::add($part, 'title', 'TEXT', __('Contact us'), __('Title'), 6);
        PartSetting::add($part, 'subtitle', 'EDITOR', '<p> Lorem ipsum dolor sit amet, consectetur adipisicing elit. Corporis dolor enim reprehenderit.</p>', __('Subtitle'), 12);
        PartSetting::add($part, 'btn', 'TEXT', __('Products'), __('Button text'), 6);
        PartSetting::add($part, 'link', 'TEXT', '/', __('Button link'), 6);
        PartSetting::add($part, 'address', 'TEXT', 'no.1, Pine st, Apple sq, TX , USA', __('Address'), 6);
        PartSetting::add($part, 'address_link', 'TEXT', '/', __('Address link'), 6);
        PartSetting::select($part, 'variant', [
            'default' => __('Default'),
            'surface' => __('Surface'),
        ], 'default', __('Background'), 6);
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
