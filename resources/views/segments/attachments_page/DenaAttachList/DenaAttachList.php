<?php

namespace Resources\Views\Segments;

use App\Models\Part;
use App\Support\PartSetting;

class DenaAttachList
{
    public static function onAdd(?Part $part = null)
    {
        PartSetting::add($part, 'title', 'TEXT', __('Website attachments list') . ' [ pdf, docx, zip, png, jpg, svg, mp4, rar, mp3 ]', __('Subtitle'), 6);
    }

    public static function onRemove(?Part $part = null)
    {
    }

    public static function onMount(?Part $part = null)
    {
        return $part;
    }
}
