<?php

namespace Resources\Views\Segments;

use App\Models\Part;
use App\Support\PartSetting;

class GisooVideo
{
    public static function onAdd(?Part $part = null)
    {
        PartSetting::add($part, 'mp4', 'FILE', null, __('Video'), 12);
        PartSetting::add($part, 'deg', 'NUMBER', 35, __('Angle') . ' 1', 6, ['xmin' => -180, 'xmax' => 180, 'name' => 'gisso-deg-1', 'suffix' => 'deg']);
        PartSetting::add($part, 'deg2', 'NUMBER', 35, __('Angle') . ' 2', 6, ['xmin' => -180, 'xmax' => 180, 'name' => 'gisso-deg-2', 'suffix' => 'deg']);
    }

    public static function onRemove(?Part $part = null)
    {
    }

    public static function onMount(?Part $part = null)
    {
        return $part;
    }
}
