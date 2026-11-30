@php
    $preloaderPart = ($preloader ?? null) instanceof \App\Models\Part ? $preloader : (($data ?? null) instanceof \App\Models\Part ? $data : null);
@endphp
<div id="LinePreloader" class="LinePreloader live-setting"
     data-live="{{$preloaderPart ? $preloaderPart->area_name.'_'.$preloaderPart->part : 'preloader_LinePreloader'}}"
     role="status" aria-label="{{__('Loading')}}"></div>
