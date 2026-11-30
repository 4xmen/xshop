<?php

namespace Resources\Views\Segments;

use App\Models\Group;
use App\Models\Part;
use App\Support\PartSetting;

class SiteFooter
{
    public static function onAdd(?Part $part = null)
    {
        if ($part === null) {
            return;
        }
        PartSetting::select($part, 'layout', [
            'columns' => __('Columns'),
            'simple' => __('Simple'),
            'minimal' => __('Minimal'),
            'newsletter' => __('Newsletter'),
            'centered' => __('Centered'),
            'mega' => __('Mega'),
        ], 'columns', __('Layout'));
        PartSetting::add($part, 'about', 'EDITOR', '', __('About text'), 12);
        $group = Group::first()?->id;
        foreach ([1 => __('FAQ'), 2 => __('About us'), 3 => __('Other')] as $i => $title) {
            PartSetting::add($part, 'title' . $i, 'TEXT', $title, __('Title') . ' ' . $i, 6);
            PartSetting::add($part, 'group' . $i, 'GROUP', $group, __('Group') . ' ' . $i, 6);
        }
        PartSetting::add($part, 'title4', 'TEXT', '', __('Title') . ' 4', 6);
        PartSetting::add($part, 'group4', 'GROUP', null, __('Group') . ' 4', 6);
        PartSetting::add($part, 'show_contact', 'CHECKBOX', 1, __('Show contact details'), 6);
        PartSetting::add($part, 'show_social', 'CHECKBOX', 1, __('Show social links'), 6);
        PartSetting::add($part, 'badges', 'EDITOR', '', __('Trust badges'), 12);
        PartSetting::add($part, 'newsletter_title', 'TEXT', __('Join our newsletter'), __('Newsletter title'), 6);
        PartSetting::add($part, 'newsletter_url', 'TEXT', '', __('Newsletter form URL'), 6);
        PartSetting::add($part, 'newsletter_text', 'TEXT', __('Be the first to hear about new products and offers.'), __('Newsletter text'), 12);
        PartSetting::add($part, 'app_android', 'TEXT', '', __('Android app link'), 6);
        PartSetting::add($part, 'app_ios', 'TEXT', '', __('iOS app link'), 6);
        PartSetting::add($part, 'payments', 'EDITOR', '', __('Payment badges'), 12);
    }

    public static function onRemove(?Part $part = null)
    {
    }

    public static function onMount(?Part $part = null)
    {
        return $part;
    }
}
