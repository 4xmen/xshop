<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Setting extends Model
{
    use HasFactory, HasTranslations;

    public $translatable = ['value'];

    public static $settingTypes = ['TEXT', 'NUMBER', 'LONGTEXT', 'CODE', 'EDITOR',
        'CATEGORY', 'GROUP', 'CHECKBOX', 'FILE', 'COLOR', 'SELECT', 'MENU', 'LOCATION', 'CREATOR',
        'ICON','DATE','DATETIME','TIME','PRODUCT_QUERY','POST_QUERY','CATEGORY_SET','GROUP_SET','CREATOR_SET','PAGE_SET','SETS'];

    protected static function booted(): void
    {
        static::creating(function (Setting $setting) {
            if ($setting->section === 'theme' && static::where('key', $setting->key)->exists()) {
                return false;
            }
        });
    }

    public function getData()
    {
        return json_decode($this->data, true);
    }
}
