<section class="ParallaxShort live-setting" data-live="{{$data->area_name.'_'.$data->part}}"
         style="--ps-image: url('{{asset('upload/images/'.$data->area_name.'.'.$data->part.'.jpg')}}')">
    @php
        $key = $data->area_name.'_'.$data->part;
        $hTag = findArea($data->area_name)?->use_default ? 'h2' : 'h1';
        $subtitle = getSetting($key.'_subtitle');
    @endphp
    <div class="{{gfx()['container']}}">
        {{-- Content --}}
        <div class="ps-content">
            <{{$hTag}} class="ps-title" dir="auto">{{getSetting($key.'_title')}}</{{$hTag}}>
            @if($subtitle)
                <p class="ps-subtitle" dir="auto">{{$subtitle}}</p>
            @endif
        </div>
    </div>
</section>
