<?php

namespace Resources\Views\Segments;

use App\Models\Part;
use App\Support\PartSetting;
use Database\Factories\PostFactory;

class CounterPlus
{
    public static $count = 4;

    public static function onAdd(?Part $part = null)
    {
        PartSetting::add($part, 'bg', 'COLOR', '#ffffff', __('Item background'), 6, ['name' => 'counter-plus-item-bg']);
        PartSetting::add($part, 'color', 'COLOR', '#000000', __('Item text color'), 6, ['name' => 'counter-plus-item-text-color']);

        $icons = PostFactory::$icons;
        for ($i = 1; $i <= self::$count; $i++) {
            shuffle($icons);
            PartSetting::add($part, 'title' . $i, 'TEXT', 'Counter ' . $i, __('Title') . ' ' . $i, 4);
            PartSetting::add($part, 'icon' . $i, 'ICON', $icons[0], __('Icon') . ' ' . $i, 6);
            $link = PartSetting::add($part, 'link' . $i, 'TEXT', '#' . $i, __('Link') . ' ' . $i, 6);
            if ($link !== null) {
                $link->ltr = true;
                $link->save();
            }
            PartSetting::add($part, 'number' . $i, 'NUMBER', rand(100, 4000), __('Number') . ' ' . $i, 4, ['xmin' => 0, 'xmax' => 9007199254740992]);
        }

        PartSetting::select($part, 'variant', [
            'cards' => __('Cards'),
            'band' => __('Coloured band'),
        ], 'cards', __('Style'), 6);
        PartSetting::add($part, 'suffix', 'TEXT', '+', __('Number suffix'), 6);
    }

    public static function onRemove(?Part $part = null)
    {
    }

    public static function onMount(?Part $part = null)
    {
        return $part;
    }
}
