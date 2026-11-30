<?php

namespace Resources\Views\Segments;

use App\Models\Part;
use App\Support\PartSetting;
use Illuminate\Support\Facades\File;

class HodHeader
{
    public static function onAdd(?Part $part = null)
    {
        if ($part === null) {
            return;
        }
        PartSetting::add(
            $part,
            'png',
            'FILE',
            'url("' . asset('upload/images/' . $part->area_name . '.' . $part->part . '.png') . '")',
            __('Pattern image'),
            12,
            ['name' => 'hod-img']
        );

        $source = __DIR__ . '/../../default-assets/hodhod.png';
        $target = public_path('upload/images/') . $part->area_name . '.' . $part->part . '.png';
        if (File::exists($source) && !File::exists($target)) {
            File::copy($source, $target);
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
