<?php

namespace Resources\Views\Segments;

use App\Models\Part;
use App\Support\PartSetting;
use Illuminate\Support\Facades\File;

class TimerEvent
{
    public static function onAdd(?Part $part = null)
    {
        PartSetting::add($part, 'title', 'TEXT', 'Next event title', __('Title'), 6);
        PartSetting::add($part, 'jpg', 'FILE', null, __('Image'), 6);
        PartSetting::add($part, 'date', 'DATETIME', strtotime('next friday'), __('Event date and time'), 12);
        PartSetting::add($part, 'last', 'EDITOR', 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Cupiditate dignissimos dolores doloribus eaque expedita facilis ipsa itaque maiores minus nam neque, porro ratione sapiente sint unde ut vero voluptatibus voluptatum.', __('Content'), 12);

        $target = public_path('upload/images/') . $part->area_name . '.' . $part->part . '.jpg';
        if (!File::exists($target)) {
            File::copy(__DIR__ . '/../../default-assets/bg.jpg', $target);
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
