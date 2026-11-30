<?php

namespace Resources\Views\Segments;

use App\Models\Part;
use App\Models\Slider;
use App\Support\PartSetting;

class HeroSlider
{
    public const SLIDE_DATA = [
        'btn' => 'View offer',
        'link' => '/',
        'subtitle' => '',
        'eyebrow' => '',
    ];

    public static function onAdd(?Part $part = null)
    {
        if ($part === null) {
            return;
        }
        self::addSlideData($part, self::SLIDE_DATA);
        PartSetting::select($part, 'variant', [
            'overlay' => __('Text over image'),
            'split' => __('Text beside image'),
            'caption' => __('Image with caption'),
            'mosaic' => __('Slider with promo tiles'),
            'minimal' => __('Centered text above image'),
        ], 'overlay', __('Layout'), 4);
        PartSetting::select($part, 'ratio', [
            '16x9' => '16:9',
            '21x9' => '21:9',
        ], '16x9', __('Desktop aspect ratio'), 4);
        PartSetting::add($part, 'autoplay', 'CHECKBOX', 1, __('Autoplay'), 4);
    }

    public static function onRemove(?Part $part = null)
    {
        if ($part === null) {
            return;
        }
        self::removeSlideData($part, array_keys(self::SLIDE_DATA));
    }

    public static function onMount(?Part $part = null)
    {
        return $part;
    }

    public static function addSlideData(Part $part, array $defaults): void
    {
        $prefix = PartSetting::key($part, '');
        foreach (Slider::all() as $slider) {
            $data = json_decode($slider->data ?: '[]', true) ?: [];
            $keys = array_column($data, 'key');
            $changed = false;
            foreach ($defaults as $name => $value) {
                if (!in_array($prefix . $name, $keys, true)) {
                    $data[] = ['key' => $prefix . $name, 'value' => $value];
                    $changed = true;
                }
            }
            if ($changed) {
                $slider->data = json_encode($data);
                $slider->save();
            }
        }
    }

    public static function removeSlideData(Part $part, array $names): void
    {
        $prefix = PartSetting::key($part, '');
        $keys = array_map(fn($name) => $prefix . $name, $names);
        foreach (Slider::all() as $slider) {
            $data = json_decode($slider->data ?: '[]', true) ?: [];
            $kept = array_values(array_filter($data, fn($item) => !in_array($item['key'] ?? null, $keys, true)));
            if (count($kept) !== count($data)) {
                $slider->data = json_encode($kept);
                $slider->save();
            }
        }
    }
}
