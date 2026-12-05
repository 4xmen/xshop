@php($mapData = array_pad(explode(',', (string) getSetting($data->area_name.'_'.$data->part.'_loc')), 3, ''))
@php($title = getSetting($data->area_name.'_'.$data->part.'_title'))
<section id='InlineMap' class='InlineMap live-setting' data-live="{{$data->area_name.'_'.$data->part}}">
    <div class="{{gfx()['container']}}">
        {{-- Rounded map with a floating title chip --}}
        <div class="ilm-frame">
            <div id="mapContainer" @if(getSetting($data->area_name.'_'.$data->part.'_dark')) class="dark-mode" @endif></div>
            @if(!empty($title))
                <a class="ilm-chip" href="{{getSetting($data->area_name.'_'.$data->part.'_link')}}">
                    <i class="ri-map-pin-2-fill" aria-hidden="true"></i>
                    <span>{{$title}}</span>
                    <i class="ri-arrow-right-up-line ilm-go" aria-hidden="true"></i>
                </a>
            @endif
        </div>
    </div>
    <input type="hidden" id="maplat" value="{{$mapData[0]}}">
    <input type="hidden" id="maplng" value="{{$mapData[1]}}">
    <input type="hidden" id="mapzoom" value="{{$mapData[2]}}">
</section>
