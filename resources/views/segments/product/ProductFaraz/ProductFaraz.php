<?php

namespace Resources\Views\Segments;

use App\Models\Part;
use App\Support\PartSetting;

class ProductFaraz
{
    public static function onAdd(?Part $part = null)
    {
        PartSetting::add($part, 'text', 'EDITOR', '<p> Lorem ipsum dolor sit amet, consectetur adipisicing elit. At eligendi itaque unde? </p>', __('Side box content'), 12);
        PartSetting::add($part, 'color', 'COLOR', '#111111', __('Box text color'), 6, ['name' => 'faraz-color']);
        PartSetting::add($part, 'bg', 'COLOR', '#ffffff', __('Box background color'), 6, ['name' => 'faraz-bg']);
    }

    public static function onRemove(?Part $part = null)
    {
    }

    public static function onMount(?Part $part = null, $model = null)
    {
        if ($part === null || $model === null || !method_exists($model, 'approvedComments')) {
            return $part;
        }
        $part->comments = $model->approvedComments()->with('children')->whereNull('parent_id')->orderByDesc('id')->get();
        $part->commentable_type = get_class($model);
        $part->commentable_id = $model->id;

        return $part;
    }
}
