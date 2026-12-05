<header class="ParallaxHeader live-setting" data-live="{{$data->area_name.'_'.$data->part}}"
        style="background-image: url('{{$bg??asset('upload/images/'.$part->area_name . '.' . $part->part.'.jpg')}}')">
    <div class="{{gfx()['container']}} ph-inner">
        <h1 class="ph-title">{{$title}}</h1>
        @if(!empty($subtitle))
            <p class="ph-subtitle">{{$subtitle}}</p>
        @endif
    </div>
</header>
