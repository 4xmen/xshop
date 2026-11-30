<?php

namespace Resources\Views\Segments;

use App\Models\Group;
use App\Models\Part;
use App\Models\Setting;
use App\Support\PartSetting;

class PostsIconSimple
{
    public static function onAdd(?Part $part = null)
    {
        $key = $part->area_name . '_' . $part->part;
        if (!Setting::where('key', $key)->exists()) {
            $setting = new Setting();
            $setting->section = 'theme';
            $setting->key = $key;
            $setting->value = Group::first()?->id;
            $setting->type = 'GROUP';
            $setting->size = 6;
            $setting->title = $part->area_name . ' › ' . $part->part . ' › ' . __('Group');
            $setting->save();
            PartSetting::flush();
        }
        PartSetting::add($part, 'limit', 'NUMBER', 3, __('Items count'), 6, ['xmin' => 2, 'xmax' => 12]);
    }

    public static function onRemove(?Part $part = null)
    {
        Setting::where('key', $part->area_name . '_' . $part->part)->first()?->delete();
    }

    public static function onMount(?Part $part = null)
    {
        return $part;
    }
}
