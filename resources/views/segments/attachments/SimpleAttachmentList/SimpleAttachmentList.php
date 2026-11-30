<?php

namespace Resources\Views\Segments;

use App\Models\Part;

class SimpleAttachmentList
{
    public static function onAdd(?Part $part = null)
    {
    }

    public static function onRemove(?Part $part = null)
    {
    }

    public static function onMount(?Part $part = null, $model = null)
    {
        if ($model == null || $part == null || !method_exists($model, 'visible_attachs')) {
            return $part;
        }
        $part->attachs = $model->visible_attachs();
        return $part;
    }
}
