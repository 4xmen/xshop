@php
    $preloaderPart = ($preloader ?? null) instanceof \App\Models\Part ? $preloader : (($data ?? null) instanceof \App\Models\Part ? $data : null);
    $preloaderSrc = 'upload/images/PreloaderImage.gif';
    $uploadedSrc = 'upload/file/PreloaderImage.gif';
    if (is_file(public_path($uploadedSrc)) && (!is_file(public_path($preloaderSrc)) || filemtime(public_path($uploadedSrc)) >= filemtime(public_path($preloaderSrc)))) {
        $preloaderSrc = $uploadedSrc;
    }
    $preloaderSize = is_file(public_path($preloaderSrc)) ? @getimagesize(public_path($preloaderSrc)) : false;
    [$preloaderWidth, $preloaderHeight] = $preloaderSize ?: [256, 256];
@endphp
<div id="PreloaderImage" class="PreloaderImage live-setting"
     data-live="{{$preloaderPart ? $preloaderPart->area_name.'_'.$preloaderPart->part : 'preloader_PreloaderImage'}}"
     role="status" aria-label="{{__('Loading')}}">
    <div class="PreloaderImage__media">
        <x-ui.image :src="asset($preloaderSrc)" alt="" :width="$preloaderWidth" :height="$preloaderHeight" :lazy="false"/>
    </div>
</div>
