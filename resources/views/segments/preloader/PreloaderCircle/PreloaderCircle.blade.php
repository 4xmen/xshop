@php
    $preloaderPart = ($preloader ?? null) instanceof \App\Models\Part ? $preloader : (($data ?? null) instanceof \App\Models\Part ? $data : null);
    $variant = partSetting($preloaderPart, 'variant', 'circle');
@endphp
<div id="PreloaderCircle" @class(['PreloaderCircle', 'live-setting', 'PreloaderCircle--line' => $variant === 'line'])
     data-live="{{$preloaderPart ? $preloaderPart->area_name.'_'.$preloaderPart->part : 'preloader_PreloaderCircle'}}"
     role="status" aria-label="{{__('Loading')}}">
    @if($variant === 'line')
        <span class="PreloaderCircle__bar"></span>
    @else
        <div class="preloader">
            <svg viewBox="0 0 102 102" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
                <path class="big-circle" d="M101 51C101 78.6142 78.6142 101 51 101C23.3858 101 1 78.6142 1 51"
                      stroke-width="2"/>
                <path class="small-circle" d="M91 51C91 28.9086 73.0914 11 51 11C28.9086 11 11 28.9086 11 51"
                      stroke-width="2"/>
            </svg>
        </div>
    @endif
</div>
