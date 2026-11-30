<?php

use App\Helpers;
use App\Models\Attachment;
use App\Models\Setting;
use App\Models\Group;
use App\Models\Category;
use App\Models\Area;
use App\Models\Part;
use App\Models\Post;
use App\Models\Page;
use App\Models\Menu;
use App\Models\Product;
use App\Models\Rate;
use App\Models\Creator;
use Illuminate\Support\Facades\Route;
use GuzzleHttp\Client;


/**
 * @param $langCode string code like fa
 * @return bool
 */
function langIsRTL($langCode)
{
    $rtlLanguages = [
        'ar', // Arabic
        'arc', // Aramaic
        'dv', // Divehi
        'fa', // Persian (Farsi)
        'ha', // Hausa
        'he', // Hebrew
        'khw', // Khowar
        'ks', // Kashmiri
        'ku', // Kurdish
        'ps', // Pashto
        'ur', // Urdu
        'yi', // Yiddish
        'ug', // Uyghur
        'sd', // Sindhi
        'syr', // Syriac
        'dhv', // Dhivehi
        'sqr', // Siirt Arabic
        'sam', // Samaritan Aramaic
        'man', // Mandaic
        'men', // Mende
        'nqo', // N'Ko
        'phn', // Phoenician
        'syr', // Syriac
        'th', // Thaana
    ];

    return in_array(strtolower($langCode), $rtlLanguages);
}

/**
 * @param $lang string code like fa
 * @return string
 */
function getEmojiLanguagebyCode($lang): string
{
    $languages = [
        "af" => "🇿🇦", // Afrikaans
        "sq" => "🇦🇱", // Albanian
        "am" => "🇪🇹", // Amharic
        "ar" => "🇸🇦", // Arabic
        "hy" => "🇦🇲", // Armenian
        "az" => "🇦🇿", // Azerbaijani
        "eu" => "🇪🇸", // Basque
        "be" => "🇧🇾", // Belarusian
        "bn" => "🇧🇩", // Bengali
        "bs" => "🇧🇦", // Bosnian
        "bg" => "🇧🇬", // Bulgarian
        "ca" => "🇪🇸", // Catalan
        "zh" => "🇨🇳", // Chinese
        "hr" => "🇭🇷", // Croatian
        "cs" => "🇨🇿", // Czech
        "da" => "🇩🇰", // Danish
        "nl" => "🇳🇱", // Dutch
        "en" => "🇺🇸", // English
        "et" => "🇪🇪", // Estonian
        "fi" => "🇫🇮", // Finnish
        "fr" => "🇫🇷", // French
        "gl" => "🇪🇸", // Galician
        "ka" => "🇬🇪", // Georgian
        "de" => "🇩🇪", // German
        "el" => "🇬🇷", // Greek
        "gu" => "🇮🇳", // Gujarati
        "ht" => "🇭🇹", // Haitian
        "he" => "🇮🇱", // Hebrew
        "hi" => "🇮🇳", // Hindi
        "hu" => "🇭🇺", // Hungarian
        "is" => "🇮🇸", // Icelandic
        "id" => "🇮🇩", // Indonesian
        "ga" => "🇮🇪", // Irish
        "it" => "🇮🇹", // Italian
        "ja" => "🇯🇵", // Japanese
        "kk" => "🇰🇿", // Kazakh
        "ko" => "🇰🇷", // Korean
        "lv" => "🇱🇻", // Latvian
        "lt" => "🇱🇹", // Lithuanian
        "mk" => "🇲🇰", // Macedonian
        "ms" => "🇲🇾", // Malay
        "ml" => "🇮🇳", // Malayalam
        "mt" => "🇲🇹", // Maltese
        "mn" => "🇲🇳", // Mongolian
        "no" => "🇳🇴", // Norwegian
        "ps" => "🇦🇫", // Pashto
        "fa" => "🇮🇷", // Persian
        "pl" => "🇵🇱", // Polish
        "pt" => "🇵🇹", // Portuguese
        "ro" => "🇷🇴", // Romanian
        "ru" => "🇷🇺", // Russian
        "sr" => "🇷🇸", // Serbian
        "sk" => "🇸🇰", // Slovak
        "sl" => "🇸🇮", // Slovenian
        "es" => "🇪🇸", // Spanish
        "sw" => "🇰🇪", // Swahili
        "sv" => "🇸🇪", // Swedish
        "ta" => "🇮🇳", // Tamil
        "te" => "🇮🇳", // Telugu
        "th" => "🇹🇭", // Thai
        "tr" => "🇹🇷", // Turkish
        "uk" => "🇺🇦", // Ukrainian
        "ur" => "🇵🇰", // Urdu
        "uz" => "🇺🇿", // Uzbek
        "vi" => "🇻🇳", // Vietnamese
        "cy" => "🇬🇧"  // Welsh
    ];
    $lang = strtolower($lang);
    if (array_key_exists($lang, $languages)) {
        return $languages[$lang];
    } else {
        return "❓";
    }
}

/**
 * has route as named we want this model?
 * @param $name string
 * @param $endRoute string 'index' or alt list
 * @return bool
 */

function hasRoute($name): bool
{
    // create route
    $routes = explode('.', request()->route()->getName());
    $routes[count($routes) - 1] = $name;
    $cRuote = implode('.', $routes);

    if (\Illuminate\Support\Facades\Route::has($cRuote)) {
        return true;
    } else {
        return false;
    }
}

/**
 * Checks whether a route exists after replacing the final segment
 * of the current route name with the given name.
 *
 * @param string $name The replacement route-name segment
 * @return bool
 */
function getRoute($name, $args = []): string|null
{
    // create route
    $routes = explode('.', request()->route()->getName()??'');
    $routes[count($routes) - 1] = $name;
    $cRuote = implode('.', $routes);

    if (\Illuminate\Support\Facades\Route::has($cRuote)) {
        return \route($cRuote, $args);
    } else {
        return null;
    }
}


/**
 * make sort link suffix
 * @param $col string
 * @return string
 */
function sortSuffix($col): string
{
    if (request()->sort == $col) {
        if (request('sortType', 'asc') == 'desc') {
            return '&sortType=asc';
        } else {
            return '&sortType=desc';
        }
    } else {
        return '';
    }
}


/**
 * make array compatible | help us to translate
 * @param $array
 * @param $translate
 * @return false|string
 */
function arrayNormalizeVueCompatible($array, $translate = false): false|string
{
    $result = [];
    foreach ($array as $index => $item) {
        $result[] = ['id' => $index, 'name' => ($translate ? __($item) : $item)];
    }
    return json_encode($result);
}


/**
 * check string is json or not
 * @param $string
 * @return bool
 */
function isJson($string): bool
{
    if (!is_string($string)) {
        return false;
    }

    json_decode($string);

    return json_last_error() === JSON_ERROR_NONE;
}


/**
 * save admin batch log
 * @param $method
 * @param $cls class
 * @param $ids
 * @return void
 */
function logAdminBatch($method, $cls, $ids): void
{
    $act = explode('\\', $method);
    foreach ($ids as $id) {
        auth()->user()->logs()->create([
            'action' => $act[count($act) - 1],
            'loggable_type' => $cls,
            'loggable_id' => $id,
        ]);
    }
}

/**
 * save admin log
 * @param $method
 * @param $cls class
 * @param $id
 * @return void
 */
function logAdmin($method, $cls, $id): void
{
    $act = explode('\\', $method);
    auth()->user()->logs()->create([
        'action' => $act[count($act) - 1],
        'loggable_type' => $cls,
        'loggable_id' => $id,
    ]);
}
/*
 * Get theme engine template values (Graphic)
 * like: primary-color, bg color, border-radius  & etc.
 */
function gfx()
{
    if (!app()->bound('xshop.gfx')) {
        app()->instance('xshop.gfx', \App\Models\Gfx::pluck('value', 'key'));
    }
    return app('xshop.gfx');
}


/**
 * http build query with excepts
 * @param $except
 * @return string
 */
function queryBuilder($except = null)
{
    $queries = request()->toArray();
    if ($except != null) {
        unset($queries[$except]);
        unset($queries['sortType']);
    }
    return http_build_query($queries);
}


/**
 * @param $name
 * @param $replace_char string
 * @return string
 */
function sluger($name, $replace_char = '-')
{
    // special chars
    $name = str_replace(['&', '+', '@', '*'], ['and', 'plus', 'at', 'star'], $name);

    // replace non letter or digits by -
    $name = preg_replace('~[^\pL\d\.]+~u', $replace_char, $name);

    // transliterate
    $name = iconv('utf-8', 'utf-8//TRANSLIT', $name);

    // trim
    $name = trim($name, $replace_char);

    // remove duplicate -
    $name = preg_replace('~-+~', $replace_char, $name);

    // lowercase
    $name = strtolower($name);

    if (empty($name)) {
        return 'N-A';
    }

    return substr($name, 0, 120);
}


/**
 * generate last item of breadcrumb of admin panel
 * @return void
 */
function lastCrump()
{

    $routes = explode('.', Route::currentRouteName());
    if (count($routes) != 3) {
        echo '<li >
        <a>
            <i class="ri-folder-chart-line" ></i>
            <span>' . __(ucfirst($routes[count($routes) - 1])) . '</span>
        </a>
    </li>';
        return;
    }
    $route = $routes[count($routes) - 1];
    if ($route == 'home') {
        return;
    }

    if ($route == 'all' || $route == 'index' || $route == 'list') {
        echo '<li >
        <a>
            <i class="ri-list-check" ></i>
            <span>' . __(Str::plural(ucfirst($routes[count($routes) - 2]))) . '</span>
        </a>
    </li>';
    } else {
        $link = '#';
        $temp = $routes;
        array_pop($temp);
        $temp = implode('.', $temp) . '.';
        $link = \route($temp . 'index');
        echo '<li>
        <a href="' . $link . '">
            <i class="ri-list-check" ></i>
            <span>' . __(ucfirst(Str::plural($routes[count($routes) - 2]))) . '</span>
        </a>
    </li>';
        switch ($route) {
            case 'create':
                $title = __('Add') . ' ' . __($routes[count($routes) - 2]);
                $icon = 'ri-add-line';
                break;
            case 'edit':
                $title = __('Edit') . ' ' . __($routes[count($routes) - 2]);
                $icon = 'ri-edit-line';
                break;
            case 'show':
                $title = __('Show') . ' ' . __($routes[count($routes) - 2]);
                $icon = 'ri-eye-line';
                break;
            case 'sort':
                $title = __('Sort') . ' ' . __($routes[count($routes) - 2]);
                $icon = 'ri-sort-number-asc';
                break;
            case 'trashed':
                $title = __('Trashed') . ' ' . __($routes[count($routes) - 2]);
                $icon = 'ri-delete-bin-6-line';
                break;

            case 'design':
                $title = __('Design') . ' ' . __($routes[count($routes) - 2]);
                $icon = 'ri-paint-brush-line';
                break;
            default:
                $title = __('') . ' ' . __(ucfirst($routes[count($routes) - 1]));
                $icon = 'ri-bubble-chart-line';
                break;
        }
        echo '<li>
            <a>
                <i class="' . $icon . '" ></i>
               <span> ' . $title . ' </span>
            </a>
        </li>';
    }
}


/**
 * @param $cats array categories or groups as nested ul li wih checkbox for admin panel
 * @param $checked array witch one checked default
 * @param $parent null|integer parent id
 * @return string
 */
function showCatNestedControl($cats, $checked = [], $parent = null)
{
    $ret = "";
    foreach ($cats as $cat) {
        if ($cat->parent_id == $parent) {
            $ret .= "<li>";
            $check = in_array($cat->id, $checked) ? 'checked=""' : '';
            $ret .= "<label><input type='checkbox' name='cat[]' value='{$cat->id}' $check />";
            $ret .= $cat->name . '</label>';
            $ret .= showCatNestedControl($cats, $checked, $cat->id);
            $ret .= "</li>";
        }
    }
    if ($parent == null) {
        return $ret;
    } else {
        return "<ul class='ps-3'> $ret </ul>";
    }
}

/**
 * @param $cats array categories or groups as nested ul li wih checkbox
 * @param $checked array witch one checked default
 * @param $parent null|integer parent id
 * @return string
 */
function showCatNested($cats, $parent = null)
{
    $ret = "";
    foreach ($cats as $cat) {
        if ($cat->parent_id == $parent && !$cat->hide) {
            $ret .= "<li class='category-nested-{$cat->id}'>";
            $ret .= "<a href='" . $cat->webUrl() . "'>";
            $ret .= $cat->name . '</a>';
            $ret .= showCatNested($cats, $cat->id);
            $ret .= "</li>";
        }
    }
    if ($parent == null) {
        return $ret;
    } else {
        return "<ul class='ps-3'> $ret </ul>";
    }
}

/**
 * find model name form morph
 * @param $modelable_type
 * @param $modelable_id
 * @return string
 */
function getModelName($modelable_type, $modelable_id)
{
    $r = explode('\\', $modelable_type);
    return $r[count($r) - 1] . ':' . $modelable_id;
}

/**
 * find model show link form morph
 * @param $modelable_type
 * @param $modelable_id
 * @return string
 */
function getModelLink($modelable_type, $modelable_id)
{
    $r = explode('\\', $modelable_type);
    $model = strtolower($r[count($r) - 1]);
    $name = 'admin.' . $model . '.show';
    if (Route::has($name)) {
        return \route($name, $modelable_id);
    } else {
        return '';
    }
}

/**
 * fix action in log
 * @param $act
 * @return string
 */
function getAction($act)
{
    $r = explode('::', $act);
    return ucfirst($r[count($r) - 1]);

}

/**
 * get all admin routes array
 * @return array
 */
function getAdminRoutes()
{
    $routes = [];
    foreach (Illuminate\Support\Facades\Route::getRoutes() as $r) {
        $name = $r->getName();

        if ($name && strpos($name, 'admin') !== false) {
            $routes[] = [
                'name' => $name,
                'url' => $r->uri(),
            ];
        }
    }

    return $routes;
}

/**
 * get all client routes array
 * @return array
 */
function getClientRoutes()
{
    $routes = [];
    foreach (Illuminate\Support\Facades\Route::getRoutes() as $r) {
        $name = $r->getName();

        if ($name && strpos($name, 'admin') === false) {
            $routes[] = [
                'name' => $name,
                'url' => $r->uri(),
            ];
        }
    }
    return $routes;
}


/**
 * Get model with all custom attributes.
 * @param \Illuminate\Database\Eloquent\Model $model
 * @return array
 */
function modelWithCustomAttrs($model)
{
    $data = $model->toArray();
    $attrs = $model->getMutatedAttributes();
    $attrs = array_diff($attrs, ['translations']);
    foreach ($attrs as $attr) {
        $data[$attr] = $model->getAttribute($attr);
    }
    return $data;
}


/**
 * get max size for upload
 * @return int
 */
function getMaxUploadSize()
{
    $uploadMaxSize = returnBytes(ini_get('upload_max_filesize'));
    $postMaxSize = returnBytes(ini_get('post_max_size'));

    return $postMaxSize > 0
        ? min($uploadMaxSize, $postMaxSize)
        : $uploadMaxSize;
}


/**
 * convert text to byte
 * @param $val
 * @return float|int|string
 */
function returnBytes($val)
{
    $val = trim((string) $val);

    if ($val === '') {
        return 0;
    }

    $last = strtolower($val[strlen($val) - 1]);
    $val = trim(strtolower($val), 'kgm');
    switch ($last) {
        case 'g':
            $val *= 1024 * 1024 * 1024;
            break;
        case 'm':
            $val *= 1024 * 1024;
            break;
        case 'k':
            $val *= 1024;
            break;
    }
    return $val;
}


/**
 * convert byte to human readable
 * @param $size
 * @return string
 */
function formatFileSize($size)
{
    if ($size < 1024) {
        return $size . ' bytes';
    } elseif ($size < 1048576) {
        return number_format($size / 1024, 1) . ' KB';
    } elseif ($size < 1073741824) {
        return number_format($size / 1048576, 1) . ' MB';
    } else {
        return number_format($size / 1073741824, 1) . ' GB';
    }
}


/**
 * generating hash UID by length
 * @param $length
 * @return string
 */
function generateUniqueID($length = 8)
{
    $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890';
    $uniqueID = '';

    for ($i = 0; $i < $length; $i++) {
        $randomChar = $chars[rand(0, strlen($chars) - 1)];
        $uniqueID .= $randomChar;
    }

    return $uniqueID;
}

/**
 * comment status to bypass blade error
 * @return array[]
 */
function commentStatuses()
{
    return [
        ['name' => __("Approved"), 'id' => '1'],
        ['name' => __("Rejected"), 'id' => '-1'],
        ['name' => __("Pending"), 'id' => '0']
    ];
}


/**
 * validate basic setting request b4 save
 * @param $setting
 * @param $newValue
 * @return mixed|string
 */
function validateSettingRequest($setting, $newValue)
{
    if ($setting->type === 'SELECT') {
        $options = array_map('strval', array_keys($setting->getData()['options'] ?? []));
        if ($options !== [] && !in_array((string)$newValue, $options, true)) {
            return $options[0];
        }
        return $newValue;
    }
    if (!$setting->is_basic) {
        return $newValue;
    }

    switch ($setting->key) {
        case 'optimize':
            if ($newValue != 'jpg' && $newValue != 'webp') {
                return 'webp';
            } else {
                return $newValue;
            }
        case 'gallery_thumb':
        case 'post_thumb':
        case 'product_thumb':
        case 'product_image':
            $temp = explode('x', $newValue);
            if (count($temp) != 2) {
                return '500x500';
            } else {
                if ((int)$temp[0] < 50 || (int)$temp[1] < 50) {
                    return '500x500';
                }
            }
    }
    return $newValue;
}


/**
 * get setting by key with cache
 *
 * @param string $key setting key
 * @param int $ttl cache ttl in seconds (default 3600)
 * @return string|false|mixed|null
 */
function getSetting(string $key, int $ttl = 3600)
{
    // skip cache when running in CLI or the settings table does not exist
    if (!isset($_SERVER['SERVER_NAME']) || !\Schema::hasTable('settings')) {
        return false;
    }

    $cacheKey = "setting:{$key}:" . app()->getLocale();

    // retrieve from cache or query the database and store the result
    return Cache::remember($cacheKey, $ttl, function () use ($key) {
        $setting = Setting::where('key', $key)->first();

        if (is_null($setting)) {
            return '';
        }

        $txtTypes = ['TEXT', 'LONGTEXT', 'EDITOR'];
        if (config('app.xlang') && !in_array($setting->type, $txtTypes)) {
            return $setting->raw;
        }

        return $setting->value;
    });
}

/**
 * validae convert image size
 * @param $size
 * @return string[]
 */
function imageSizeConvertValidate($size)
{
    $s = getSetting($size);

    if ($s == null) {
        $configSize = config('app.media.' . $size);

        $t = explode('x', $configSize ?: '500x500');
    } else {
        $t = explode('x', $s);
    }

    return $t;
}


/**
 * nested model with data
 * @param $items
 * @param $parent_id
 * @return string
 */
function nestedWithData($items, $parent_id = null)
{
    $r = '<ol class="ol-sortable">' . PHP_EOL;
    foreach ($items as $item) {
        if ($item->parent_id == $parent_id) {
            $name = $item->name ?? $item->title ?? $item->id;
            $r .= "<li data-id='{$item->id}'> <span> <i class='ri-drag-move-2-line'></i> {$name}</span>" . PHP_EOL;
            if ($item->hasAttribute('parent_id')) {
                $r .= nestedWithData($items, $item->id);
            }
            $r .= PHP_EOL . ' </li>';
        }
    }
    $r .= '</ol>' . PHP_EOL;
    return $r;
}


/**
 * check has part if return first
 * @param $areaName
 * @return \App\Models\Part|false
 */
function hasPart($areaName)
{
    $a = Area::where('name', $areaName)->first();
    if ($a == null) {
        return false;
    }

    $p = Part::where('area_id', $a->id)->first();
    if ($p == null) {
        return false;
    }
    return $p;

}


/**
 * get parts of area
 * @param $areaName
 * @param null $custom custom theme
 * @return Part[]|\Illuminate\Database\Eloquent\Collection|\LaravelIdea\Helper\App\Models\_IH_Part_C
 */
function getParts($areaName, $custom = null)
{
    if ($custom != null) {
        $customs = Part::whereRaw('LOWER(custom) = ?', [mb_strtolower($custom)])->orderBy('sort');

        if ($customs->exists()) {
            return $customs->get();
        }
    }

    $area = Area::where('name', $areaName)->first();

    if ($area == null) {
        return collect();
    }

    return $area->parts()->orderBy('sort')->get();
}


function productGridBlade(): string
{
    static $blade = null;
    if ($blade === null) {
        $area = Area::where('name', 'product-grid')->first();
        $blade = $area ? $area->defPart() : 'segments.product_grid.DefaultProductGrid.DefaultProductGrid';
    }
    return $blade;
}


/**
 * get setting by group
 * @param $group
 * @return array
 */
function pageHeading(): string
{
    if (app()->bound('xshop.page-heading')) {
        return 'h2';
    }
    app()->instance('xshop.page-heading', true);

    return 'h1';
}

function partSetting($part, string $name, mixed $default = null): mixed
{
    return $part instanceof \App\Models\Part ? \App\Support\PartSetting::get($part, $name, $default) : $default;
}

function getSettingsGroup($group)
{
    $result = [];
    foreach (Setting::where('key', 'LIKE', $group . '%')
                 ->whereNotNull('value')->get(['key', 'value']) as $r) {
        if ($r->value != null && $r->value != '') {
            $result[mb_substr($r->key, mb_strlen($group))] = $r->value;
        }
    }

    return $result;
}


/**
 * get different color by backgroun
 * @param $bgColor
 * @return string
 */
function getGrayscaleTextColor($bgColor)
{
    if (hexToRgb($bgColor) === null) {
        return null;
    }

    return contrastRatio($bgColor, '#000000') >= contrastRatio($bgColor, '#ffffff') ? '#000000' : '#ffffff';
}

function hexToRgb(?string $hex): ?array
{
    $hex = ltrim(trim((string)$hex), '#');
    if (strlen($hex) === 3 || strlen($hex) === 4) {
        $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
    }
    if (!preg_match('/^[0-9a-fA-F]{6}([0-9a-fA-F]{2})?$/', $hex)) {
        return null;
    }

    return [hexdec(substr($hex, 0, 2)), hexdec(substr($hex, 2, 2)), hexdec(substr($hex, 4, 2))];
}

function relativeLuminance(string $hex): float
{
    $rgb = hexToRgb($hex) ?? [0, 0, 0];
    $channels = array_map(function ($value) {
        $value /= 255;
        return $value <= 0.03928 ? $value / 12.92 : (($value + 0.055) / 1.055) ** 2.4;
    }, $rgb);

    return 0.2126 * $channels[0] + 0.7152 * $channels[1] + 0.0722 * $channels[2];
}

function contrastRatio(string $first, string $second): float
{
    $a = relativeLuminance($first);
    $b = relativeLuminance($second);

    return (max($a, $b) + 0.05) / (min($a, $b) + 0.05);
}

function readableColor(?string $color, ?string $background, float $minimum = 4.5): ?string
{
    $rgb = hexToRgb($color);
    if ($rgb === null || hexToRgb($background) === null) {
        return $color;
    }

    $target = contrastRatio($background, '#000000') >= contrastRatio($background, '#ffffff') ? [0, 0, 0] : [255, 255, 255];
    $candidate = sprintf('#%02x%02x%02x', ...$rgb);
    for ($step = 1; $step <= 20 && contrastRatio($candidate, $background) < $minimum; $step++) {
        $mix = $step / 20;
        $candidate = sprintf('#%02x%02x%02x', ...array_map(
            fn($channel, $goal) => (int)round($channel + ($goal - $channel) * $mix),
            $rgb,
            $target
        ));
    }

    return $candidate;
}

/**
 * get group by setting key
 * @param $key
 * @return Group
 */
function getGroupBySetting($key)
{
    return Group::with('posts')->where('id', getSetting($key) ?? 1)->first();
}

/**
 * get menu by setting key
 * @param $key
 * @return Menu
 */
function getMenuBySetting($key)
{
    if (Menu::count() == 0) {
        return [];
    }
    return Menu::with('items')->where('id', getSetting($key) ?? 1)->first();
}

/**
 * get menu's items by setting key
 * @param $key
 * @return array
 */
function getMenuBySettingItems($key)
{
    if (Menu::count() == 0) {
        return [];
    }
    $r = Menu::with('items')->where('id', getSetting($key) ?? 1)->first();
    if ($r == null) {
        $r = Menu::first();
    }
    return $r->items;
}

/**
 * get group's posts by setting key
 * @param $key
 * @param integer $limit
 * @return \App\Models\Post[]|\Illuminate\Database\Eloquent\Collection|\LaravelIdea\Helper\App\Models\_IH_Post_C|array
 */
function getGroupPostsBySetting($key, $limit = 10, $order = 'id', $dir = "DESC")
{
    $g = Group::where('id', getSetting($key) ?? 1)->first();
    if ($g == null) {
        return [];
    }
    return $g->posts()->where('status', 1)->orderBy($order, $dir)->limit($limit)->get();
}

/**
 * get category's products by setting key
 * @param $key
 * @param integer $limit
 * @param string $order
 * @param string $dir
 * @return \App\Models\Category[]|\Illuminate\Database\Eloquent\Collection|\LaravelIdea\Helper\App\Models\_IH_Post_C
 */
function getCategoryProductBySetting($key, $limit = 10, $order = 'id', $dir = "DESC")
{
    $category = Category::find(getSetting($key) ?? 1);

    if ($category == null) {
        return collect();
    }

    return $category->products()
        ->where('status', 1)
        ->orderBy($order, $dir)
        ->limit($limit)
        ->get();
}

/**
 * get  products by setting key
 * @param $key
 * @param integer $limit
 * @return \App\Models\Product[]|\Illuminate\Database\Eloquent\Collection|\LaravelIdea\Helper\App\Models\_IH_Post_C
 */
function getProductsQueryBySetting($key, $limit = 10)
{
    $data = explode(',', getSetting($key) ?: '1,id,DESC');

    $data = array_pad($data, 3, null);

    $data[1] = $data[1] ?: 'id';
    $data[2] = strtoupper($data[2] ?: 'DESC');
    if ($data[0] == 0) {
        $q = Product::where('status', 1);
    } else {
        $q = Category::with('products')->where('id', $data[0])->first();
        if ($q != null) {
            $q = $q->products()->where('status', 1);
        }
    }
    if ($q == null) {
        return [];
    }
    return $q->orderBy($data[1], $data[2])->limit($limit)->get();
}

/**
 * get posts by setting key
 * @param $key
 * @param integer $limit
 * @return \App\Models\Post[]|\Illuminate\Database\Eloquent\Collection|\LaravelIdea\Helper\App\Models\_IH_Post_C
 */
function getPostsQueryBySetting($key, $limit = 10)
{
    $data = explode(',', getSetting($key) ?? '1,id,DESC');
    if ($data[0] == 0) {
        $q = Post::where('status', 1);
    } else {
        $q = Group::with('posts')->where('id', $data[0])->first();
        if ($q != null) {
            $q = $q->posts()->where('status', 1);
        }
    }
    if ($q == null) {
        return [];
    }
    return $q->orderBy($data[1], $data[2])->limit($limit)->get();
}

/**
 * get category's children by setting key
 * @param $key
 * @param integer $limit
 * @param string $order
 * @param string $dir
 * @return \App\Models\Category[]
 */
function getCategorySubCatsBySetting($key, $limit = 10, $order = 'id', $dir = "DESC")
{
    $c = Category::with('children')->where('id', getSetting($key) ?? 1)->first();
    if ($c == null) {
        return collect();
    }
    return $c->children()->orderBy($order, $dir)->limit($limit)->get();
}

/**
 * @param null $data
 * @param null $message
 * @param null $metaTitle
 * @param null $metaDescription
 * @param null $metaImage
 * @param null $metaSourceImage
 * @param null $ogUrl
 * @param null $ogType
 * @param string $ogLocate
 * @param null $canonical_url
 * @return \Illuminate\Http\JsonResponse
 */
function success($data = null, $message = null, $meta = [], $og = [], $twitter = [], $canonical_url = null, $jsonLd = null)
{
    $defaultMeta = [
        'title' => null,
        'description' => null,
        'image' => null,
        'secure_image' => null,
    ];

    $defaultOg = [
        'url' => null,
        'type' => null,
        'site_name' => config('app.name'),
        'description' => null,
        'locate' => config('app.locale')
    ];

    $defaultTwitter = [
        'card' => 'summary_large_image',
        'site' => getSetting('social.twitter'),
        'title' => null,
        'description' => null,
        'image' => null,
    ];

    return response()->json([
        "OK" => true,
        "message" => $message,
        "data" => $data,
        "meta" => array_merge($defaultMeta, $meta),
        "og" => array_merge($defaultOg, $og),
        "twitter" => array_merge($defaultTwitter, $twitter),
        "canonical_url" => $canonical_url,
    ]);
}

/**
 * @param $errors
 * @param $status
 * @param $message
 * @param $data
 * @return \Illuminate\Http\JsonResponse
 */
function errors($errors, $status = 422, $message = null, $data = null)
{
    return response()->json([
        "OK" => false,
        "errors" => $errors,
        "message" => $message,
        "data" => $data,
    ], $status);
}

/**
 * make human readable
 * @param $text
 * @return string
 */
function readable($text)
{
    return ucfirst(trim(str_replace(['-', '_', '.'], ' ', $text)));
}


/**
 * register guest logs
 * @param $action
 * @param $type
 * @param $id
 * @return void
 */
function guestLog($action, $type = null, $id = null)
{
    $gl = new \App\Models\GuestLog();
    $gl->action = $action;
    $gl->ip = request()->ip();
    $gl->loggable_type = $type;
    $gl->loggable_id = $id;
    $gl->save();
}

/**
 * is user try more than allowed or not
 * @param $action
 * @param $max
 * @param $minutes
 * @return bool
 */
function isGuestMaxAttemptTry($action, $max = 5, $minutes = 60)
{
    if (\App\Models\GuestLog::where('ip', request()->ip())
            ->where('action', $action)
            ->where('created_at', '>', now()->subMinutes($minutes))
            ->count() >= $max) {
        return true;
    } else {
        \App\Models\GuestLog::create([
            'action' => $action,
            'ip' => request()->ip(),
        ]);
        return false;
    }
}

/**
 * home url to best experience for multi lang shops
 * @return string
 */
function homeUrl()
{
    return fixUrlLang(\route('client.welcome'));
}

/**
 * posts url to best experience for multi lang shops
 * @return string
 */
function postsUrl()
{
    return fixUrlLang(\route('client.posts'));
}

/**
 * products url to best experience for multi lang shops
 * @return string
 */
function productsUrl()
{
    return fixUrlLang(\route('client.products'));
}

/**
 * clips url to best experience for multi lang shops
 * @return string
 */
function clipsUrl()
{
    return fixUrlLang(\route('client.clips'));
}

/**
 * galleries url to best experience for multi lang shops
 * @return string
 */
function gallariesUrl()
{
    return fixUrlLang(\route('client.galleries'));
}

/**
 * attachments url to best experience for multi lang shops
 * @return string
 */
function attachmentsUrl()
{
    return fixUrlLang(\route('client.attachments'));
}

/**
 * tag url to best experience for multi lang shops
 * @return string
 */
function tagUrl($slug)
{
    return fixUrlLang(route('client.tag', $slug));
}

/**
 * fix url for multilang shops
 * @param $url
 * @return array|mixed|string|string[]
 */
function fixUrlLang($url)
{
    if (config('app.xlang.active') && app()->getLocale() != config('app.xlang.main')) {
        $welcome = \route('client.welcome');
        $localizedWelcome = $welcome . (str_ends_with($welcome, '/') ? '' : '/') . app()->getLocale();

        if (str_contains($url, $localizedWelcome)) {
            return $url;
        }

        return str_replace($welcome, $localizedWelcome, $url);
    }

    return $url;
}

/**
 * @param $props
 * @return array
 */
function usableProp($props): array
{
    $result = [];

    foreach ($props as $prop) {
        $tmp = [];
        foreach (json_decode($prop->options) ?? [] as $item)
        {
            $tmp[$item->value] = $item->title;
        }
        $result[$prop->name]['data'] = $tmp;
        $result[$prop->name]['icon'] = $prop->icon;
        $result[$prop->name]['unit'] = $prop->unit;
        $result[$prop->name]['searchable'] = $prop->searchable;
        $result[$prop->name]['priceable'] = $prop->priceable;
        $result[$prop->name]['type'] = $prop->type;
        $result[$prop->name]['label'] = $prop->label;
    }

    return $result;
}


/**
 * shopping card items
 * @return array|\Illuminate\Http\Resources\Json\AnonymousResourceCollection
 */
function cardItems()
{
    if (cardCount() == 0) {
        return [];
    }
    $products = Product::whereIn('id', json_decode(\Cookie::get('card'), true))
        ->where('status', 1)
        ->get();

    return \App\Http\Resources\ProductCardCollection::collection($products);
}

/**
 * shopping card items count
 * @return int
 */
function cardCount()
{
    $card = json_decode(\Cookie::get('card', '[]'), true);

    return is_array($card) ? count($card) : 0;
}

/**
 * transports json
 * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
 */
function transports()
{
    return \App\Http\Resources\TransportCollection::collection(\App\Models\Transport::all());
}

/**
 * default transport
 * @return int|mixed|null
 */
function defTrannsport()
{
    $transport = \App\Models\Transport::where('is_default', 1)->first();

    return $transport ? $transport->id : null;
}


/**
 * make translate json to use vue components
 * @param $array
 * @return false|string
 */
function vueTranslate($array)
{
    return json_encode($array);
}

/**
 * markup json Breadcrumb maker
 * @param $items
 * @return string
 */
function markUpBreadcrumbList($items)
{

    $json = [];
    $i = 0;
    foreach ($items as $index => $item) {

        $i++;
        $json[] = [
            "@type" => "ListItem",
            "position" => $i,
            "name" => $index,
        ];
        if ($item !== '' && $item !== null) {
            $json[$i - 1]['item'] = $item;
        }
    }


    $json = json_encode($json);

    return <<<RESULT

    <script type="application/ld+json">
        {
          "@context": "https://schema.org",
          "@type": "BreadcrumbList",
          "itemListElement": $json
        }
    </script>
RESULT;


}




/**
 * Send SMS
 * @param $text
 * @param $number
 * @param $args
 * @return bool
 * @throws \GuzzleHttp\Exception\GuzzleException
 */
function sendingSMS($text, $number, $args)
{

    if (config('app.sms.url') == '' || config('app.sms.url') == null) {
        return false;
    }
    if (config('app.sms.driver') == 'Kavenegar') {
        $url = str_replace('TOKEN', config('app.sms.token'), config('app.sms.url')) . '?' . http_build_query($args);
        $response = Http::get($url);
        $r = $response->json();
        if (($r['return']['status'] ?? null) != 200) {
            \Illuminate\Support\Facades\Log::error($r ?? []);
            return false;
        }
        return true;

    }
    $url = config('app.sms.url');

    foreach ($args as $k => $arg) {
        $text = str_replace('%' . $k, $arg, $text);
    }
    $fields = [
        'user' => config('app.sms.username'),
        'password' => config('app.sms.password'),
        'to' => $number,
        'from' => config('app.sms.number'),
        'text' => $text,
        'isflash' => 'false',
    ];

// Create a new Guzzle client
    $client = new Client();

    try {
        // Send a POST request
        $response = $client->post($url, [
            'form_params' => $fields,
            'headers' => [
                'Content-Type' => 'application/x-www-form-urlencoded',
                'Cache-Control' => 'no-cache',
            ],
            'timeout' => 15,
        ]);

        // Get the response body as a string
        $result = $response->getBody()->getContents();
    } catch (\Exception $e) {
        // Handle exception
        // You can log the error or return an error response here
        Log::error($e->getMessage());
        return false;
    }

    return true;

}

/**
 * table of content generator
 * @param $html
 * @return array
 */
function generateTOC($html)
{
    // Load HTML into a DOMDocument for parsing
    $doc = new DOMDocument();
    @$doc->loadHTML(mb_convert_encoding($html, 'HTML-ENTITIES', 'UTF-8'));

    $toc = '';
    $tocItems = [];
    $lastH2 = '';
    $lastH3 = '';
    $idCounter = 0;

    // Fetch all headings in the document
    $headings = $doc->getElementsByTagName('*');

    foreach ($headings as $heading) {
        if (in_array($heading->nodeName, ['h2', 'h3'])) {
            // Generate a unique ID for each heading
            $id = generateHeadingID($heading->nodeValue, $idCounter);
            $idCounter++;
            $heading->setAttribute('id', $id);

            if ($heading->nodeName === 'h2') {
                $tocItems[] = [
                    'title' => $heading->nodeValue,
                    'id' => $id,
                    'children' => []
                ];
                $lastH2 = $heading->nodeValue; // Update last H2 title
                $lastH3 = ''; // Reset last H3
            } elseif ($heading->nodeName === 'h3') {
                if ($lastH2) {
                    // Create a new child entry for the last H2
                    $tocItems[count($tocItems) - 1]['children'][] = [
                        'title' => $heading->nodeValue,
                        'id' => $id,
                    ];
                    $lastH3 = $heading->nodeValue; // Update last H3 title
                }
            }
        }
    }

    // Create the TOC HTML
    $toc .= buildTOC($tocItems);

    // Return the modified HTML and the TOC
    return [$toc, $doc->saveHTML()];
}

/**
 * generate heading ID for table of content
 * @param $text
 * @param $counter
 * @return string
 */
function generateHeadingID($text, $counter)
{
    // Convert to lowercase and replace non-alphanumeric characters with dashes
    $id = strtolower(preg_replace('/[^a-zA-Z0-9]+/', '-', $text));

    // Remove leading and trailing dashes
    $id = trim($id, '-');

    // Ensure the ID is not empty
    if (empty($id)) {
        $id = 'heading';
    }

    // Add the counter to ensure uniqueness
    $id .= '-' . $counter;

    return $id;
}

// The buildTOC function remains unchanged
function buildTOC($items)
{
    $html = '<nav aria-label="'.__('Table of contents').'">'. PHP_EOL . '<ul>';
    foreach ($items as $item) {
        $html .= '<li>';
        $html .= '<a href="#' . htmlspecialchars($item['id'], ENT_QUOTES, 'UTF-8') . '">'
            . htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8')
            . '</a>';

        if (!empty($item['children'])) {
            $html .= buildTOC($item['children']);
        }

        $html .= '</li>';
    }
    $html .= '</ul>';
    $html .= '</nav>';
    return $html;
}


/**
 * detect last rate of customer
 * @param $type
 * @param $id
 * @param $evaluation
 * @return int|mixed
 */
function detectRateCustomer($type, $id, $evaluation)
{
    if (!auth('customer')->check()) {
        return 0;
    }
    $rate = Rate::where('rater_id', auth('customer')->id())
        ->where('rater_type', \App\Models\Customer::class)
        ->where('rateable_type', $type)
        ->where('rateable_id', $id)
        ->where('evaluation_id', $evaluation);

    $rate = $rate->first();

    return $rate ? $rate->rate : 0;

}

/**
 * @param $name string area name
 * @param $model \Illuminate\Database\Eloquent\Model $custom model
 * @return Area|mixed
 */
function findArea($name, $model = null)
{

    if ($model != null && $model->theme != null) {
        return json_decode($model->theme);
    }
    return \App\Models\Area::with('parts')->where('name', $name)->first();
}

/**
 * cache number
 * @return false|mixed|string|null
 */
function cacheNumber()
{
    return getSetting('cache_number');
}


/**
 * get website main categories
 * @param $limit
 * @param $orderBy
 * @param $asc
 * @return Category[]|\LaravelIdea\Helper\App\Models\_IH_Category_C
 */
function getMainCategory($limit = 4, $orderBy = 'sort', $asc = 'ASC')
{
    return \App\Models\Category::with(['children', 'products'])->whereNull('parent_id')->limit($limit)->orderBy($orderBy, $asc)->get();
}


/**
 * get group's posts by setting key
 * @param $key
 * @param integer $limit
 * @param string $order
 * @param string $dir
 * @return \App\Models\Post[]|\Illuminate\Database\Eloquent\Collection|\LaravelIdea\Helper\App\Models\_IH_Post_C
 */
function getSubGroupSetting($key, $limit = 10, $order = 'id', $dir = "DESC")
{
    $group = Group::where('id', getSetting($key) ?? 1)->first();

    if ($group == null) {
        return collect();
    }

    return $group->children()->orderBy($order, $dir)->limit($limit)->get();
}


/**
 * get website categories set
 * @param $key
 * @param $limit
 * @param $orderBy
 * @param $asc
 * @return Category[]|\LaravelIdea\Helper\App\Models\_IH_Category_C
 */
function getCategoriesSet($key, $limit = 4, $orderBy = 'sort', $asc = 'ASC')
{
    $raw = getSetting($key);
    $ids = is_string($raw) ? json_decode($raw, true) : [];

    if (!is_array($ids)) {
        $ids = [];
    }

    $ids = array_values(array_filter($ids, 'is_numeric'));

    $allowedOrderBy = ['sort', 'id', 'name', 'created_at', 'updated_at','sort'];
    $orderBy = in_array($orderBy, $allowedOrderBy, true) ? $orderBy : 'sort';

    $direction = strtoupper((string) $asc);
    $direction = in_array($direction, ['ASC', 'DESC'], true) ? $direction : 'ASC';

    $limit = max(1, min((int) $limit, 100));

    return Category::with('products')
        ->whereIn('id', $ids)
        ->where('hide', 0)
        ->orderBy($orderBy, $direction)
        ->limit($limit)
        ->get();
}


/**
 * get website main categories
 * @param $key
 * @param $limit
 * @param $orderBy
 * @param $asc
 * @return Page[]
 */
function getPagesSet($key, $limit = 4, $orderBy = 'id', $asc = 'ASC')
{
    $raw = getSetting($key);
    $ids = is_string($raw) ? json_decode($raw, true) : [];

    if (!is_array($ids)) {
        $ids = [];
    }

    // فقط شناسه‌های عددی معتبر
    $ids = array_values(array_filter($ids, 'is_numeric'));

    $allowedOrderBy = ['id', 'title', 'created_at', 'updated_at'];
    $orderBy = in_array($orderBy, $allowedOrderBy, true) ? $orderBy : 'id';

    $direction = strtoupper((string) $asc);
    $direction = in_array($direction, ['ASC', 'DESC'], true) ? $direction : 'ASC';

    $limit = max(1, min((int) $limit, 100));

    return Page::with('parent')
        ->whereIn('id', $ids)
        ->where('status', 1)
        ->orderBy($orderBy, $direction)
        ->limit($limit)
        ->get();
}


/**
 * get website groups set
 * @param $key
 * @param $limit
 * @param $orderBy
 * @param $asc
 * @return Group[]|\LaravelIdea\Helper\App\Models\_IH_Group_C
 */
function getGroupsSet($key, $limit = 4, $orderBy = 'sort', $asc = 'ASC')
{
    $ids = json_decode(getSetting($key) ?: '[]', true);

    return \App\Models\Group::with('posts')->whereIn('id', is_array($ids) ? $ids : [])->where('hide', 0)->limit($limit)->orderBy($orderBy, $asc)->get();
}


/**
 * extract short code by key
 * @param $key
 * @param $txt
 * @return array|string[]
 */
function extractShortCode($key, $txt): array
{
    // regex to extract all ids in the text
    $pattern = '/\[' . preg_quote($key, '/') . ':(\d+)\]/';

    // match all shortcodes
    preg_match_all($pattern, $txt, $matches);

    // return empty array if no matches found
    if (empty($matches[1])) {
        return [];
    }

    // return array of all ids
    return $matches[1];
}

/**
 * fixed all short codes
 * @param $txt
 * @return string
 */
function fixShortCode($txt): string
{
    $ids = extractShortCode('ATTACHED', $txt);
    $attachs = Attachment::whereIn('id', $ids)->get();
    foreach ($attachs as $attach) {

        $data['url'] = $attach->url();
        $data['temp'] = $attach->tempUrl();
        $data['ext'] = $attach->ext;
        $data['title'] = $attach->title;
        $data['size'] = formatFileSize($attach->size);
        $data['subtitle'] = $attach->subtitle;

        $jsonData = json_encode($data, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP);

        $vueCode = "<live-attach xlang='" . e(config('app.locale')) .
            "' :attachment='" . e($jsonData) . "'></live-attach>";
        $txt = str_replace('[ATTACHED:' . $attach->id . ']', $vueCode, $txt);
    }

    return $txt;
}

/**
 * get website  creators set
 * @param $key
 * @param $limit
 * @param $orderBy
 * @param $asc
 * @return Creator[]
 */
function getCreatorSet($key, $limit = 4, $orderBy = 'sort', $asc = 'ASC')
{
    $setting = getSetting($key);
    $ids = json_decode($setting ?: '[]', true);

    // Return an empty collection if the setting is invalid or contains no IDs.
    if (!is_array($ids) || $ids === []) {
        return collect();
    }

    // Keep only numeric IDs.
    $ids = array_filter($ids, 'is_numeric');

    if ($ids === []) {
        return collect();
    }

    // Restrict dynamic SQL values to known-safe options.
    $allowedOrderColumns = ['sort', 'id', 'name'];
    $orderBy = in_array($orderBy, $allowedOrderColumns, true) ? $orderBy : 'sort';
    $direction = strtoupper($asc) === 'DESC' ? 'DESC' : 'ASC';

    return Creator::with('products')
        ->whereIn('id', $ids)
        ->orderBy($orderBy, $direction)
        ->limit(max(0, (int) $limit))
        ->get();
}

/**
 * this function check is valid markup replace or not return empty string
 * @param $markup
 * @param $keywords
 * @return string
 */
function getValidMarkup($markup, $keywords)
{
    // why 45 cuz `<script type="application/ld+json"></script>` must fill
    if (strlen($markup) <= 45) {
        return '';
    }
    $keys = array_map(
        fn ($key) => "%{$key}%",
        array_keys($keywords)
    );
    $values = array_column($keywords, 'value');
    return str_replace($keys, $values, $markup);
}


function humanValue($prop, $value): string
{
    switch ($prop->type) {
        case 'color':
            $color = is_string($value) && preg_match('/^#(?:[0-9a-fA-F]{3}|[0-9a-fA-F]{4}|[0-9a-fA-F]{6}|[0-9a-fA-F]{8})$/', $value)
                ? $value
                : 'transparent';
            $html = "<div style='background: {$color}' class='color-bullet'> &nbsp; </div>";
            break;

        case 'checkbox':
            $html = $value
                ? '<i class="ri-checkbox-circle-line"></i>'
                : '<i class="ri-close-circle-line"></i>';
            break;

        case 'select':
        case 'singlemulti':
            $options = $prop->datas ?? [];

            if (is_array($value)) {
                $labels = [];
                foreach ($value as $v) {
                    if (isset($options[$v])) {
                        $labels[] = e($options[$v]);
                    }
                }
                $html = $labels ? implode(', ', $labels) : '-';
            } else {
                $html = isset($options[$value]) ? e($options[$value]) : '-';
            }
            break;

        default:
            if (is_array($value)) {
                $tags = array_map(fn ($v) => '<span class="meta-tag">' . e($v) . '</span>', $value);
                $html = implode(' ', $tags);
            } elseif ($value === null || $value === '') {
                $html = '-';
            } else {
                $html = e($value);
            }
    }

    $unit = trim((string) $prop->unit);

    return $unit !== '' ? $html . ' ' . e($unit) : $html;
}

/**
 * check is markup input requst valid
 * use in request validator
 * @param string|null $value
 * @return bool
 */
function isValidJsonLd(?string $value): bool
{
    // first check tag
    if (! $value || ! str_contains(
            $value,
            '<script type="application/ld+json">'
        )) {
        return false;
    }

    // extract regex
    preg_match_all(
        '/<script type="application\/ld\+json">(.*?)<\/script>/s',
        $value,
        $matches
    );

    if (empty($matches[1])) {
        return false;
    }
    // check is json valid
    foreach ($matches[1] as $json) {
        json_decode(trim($json));
        if (json_last_error() !== JSON_ERROR_NONE) {
            return false;
        }
    }
    return true;
}
