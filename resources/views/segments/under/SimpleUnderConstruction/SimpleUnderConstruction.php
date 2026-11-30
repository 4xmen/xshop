<?php

namespace Resources\Views\Segments;

use App\Models\Part;
use App\Support\PartSetting;

class SimpleUnderConstruction
{
    public static function onAdd(?Part $part = null)
    {
        PartSetting::add($part, 'text', 'EDITOR', 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Cupiditate dignissimos dolores doloribus eaque expedita facilis ipsa itaque maiores minus nam neque, porro ratione sapiente sint unde ut vero voluptatibus voluptatum.', __('Message'), 12);
        PartSetting::select($part, 'variant', [
            'simple' => __('Simple'),
            'timer' => __('With countdown timer'),
        ], 'simple', __('Variant'), 6);
        PartSetting::add($part, 'date', 'DATETIME', strtotime('next friday'), __('Up time'), 6);
    }

    public static function onRemove(?Part $part = null)
    {
    }

    public static function onMount(?Part $part = null)
    {
        return $part;
    }
}
