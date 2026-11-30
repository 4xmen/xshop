<?php

namespace Resources\Views\Segments;

use App\Models\Part;
use App\Support\PartSetting;
use Database\Factories\PostFactory;

class CounterGrid
{
    public static $count = 4;

    public static function onAdd(?Part $part = null)
    {
        $icons = PostFactory::$icons;
        for ($i = 1; $i <= self::$count; $i++) {
            shuffle($icons);
            PartSetting::add($part, 'title' . $i, 'TEXT', 'Counter ' . $i, __('Title') . ' ' . $i, 4);
            PartSetting::add($part, 'icon' . $i, 'ICON', $icons[0], __('Icon') . ' ' . $i, 4);
            PartSetting::add($part, 'number' . $i, 'NUMBER', rand(100, 4000), __('Number') . ' ' . $i, 4, ['xmin' => 0, 'xmax' => 9007199254740992]);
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
