<?php

namespace Resources\Views\Segments;

use App\Models\Part;
use App\Support\PartSetting;

class LianaInvoice
{
    public static function onAdd(?Part $part = null)
    {
        PartSetting::add($part, 'desc', 'EDITOR', 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Accusamus aliquid consequuntur culpa cupiditate dignissimos dolor doloremque error facilis ipsum iure officia quam qui, tempora! Fuga harum impedit iusto magnam veniam.', __('Invoice footer description'), 12);
    }

    public static function onRemove(?Part $part = null)
    {
    }

    public static function onMount(?Part $part = null)
    {
        return $part;
    }
}
