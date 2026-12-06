@php($video = 'upload/media/'.$data->area_name.'.'.$data->part.'.mp4')
<section class='GisooVideo live-setting' data-live="{{$data->area_name.'_'.$data->part}}">
    {{-- Full-width looping video between two skewed glass panels --}}
    @if(file_exists(public_path($video)))
        <div class="gsv-frame">
            <video class="gsv-video" src="{{asset($video)}}" playsinline autoplay muted loop preload="metadata"
                   fetchpriority="low" aria-hidden="true"></video>
            <span class="gsv-glass gsv-glass-start" aria-hidden="true"></span>
            <span class="gsv-glass gsv-glass-end" aria-hidden="true"></span>
        </div>
    @endif
</section>
