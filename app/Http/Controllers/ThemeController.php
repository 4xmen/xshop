<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class ThemeController extends Controller
{

    //
    public function cssVariables()
    {

        $locale = app()->getLocale();
        if (\request()->has('lang')) {
            $locale = request()->input('lang');
        }
        $response = 'main{';
        if (langIsRTL($locale)) {
            $response .= 'font-feature-settings: "ss01";';
        }
        foreach (Setting::where('section', 'theme')->whereNotNull('data')
                     ->get(['raw', 'data', 'type']) as $color) {
            $data = json_decode($color->data);
            if (isset($data->name) && trim((string)$color->raw) !== '') {
                $response .= '--' . $data->name . ':' . $color->raw;
                if (isset($data->suffix)) {
                    $response .= $data->suffix;
                }
                $response .= ';';
                if ($color->type === 'COLOR' && ($on = getGrayscaleTextColor($color->raw)) !== null) {
                    $response .= '--' . $data->name . '-on:' . $on . ';';
                }
            }
        }
        $response .= '}';

        if (langIsRTL($locale)) {
            $response .= ' .slider-content, .tns-outer .item{ direction: rtl; }';
        }
        if (langIsRTL($locale)) {
            $response .= ' .main-dir{ direction: rtl; }';
        }else{
            $response .= ' .main-dir{ direction: ltr; }';
        }
        return response($response)->header('Content-Type', 'text/css; charset=utf-8');
    }
}
