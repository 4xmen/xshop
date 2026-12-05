@php($bg = 'upload/images/'.$data->area_name.'.'.$data->part.'.jpg')
<section class="SinaTextBg live-setting" data-live="{{$data->area_name.'_'.$data->part}}"
         @if(file_exists(public_path($bg))) style="--sina-image:url('{{asset($bg)}}')" @endif>
    <div class="{{gfx()['container']}}">
        {{-- Frosted text card over the background photo --}}
        <div class="sina-box">
            <div class="sina-text">
                {!! getSetting($data->area_name.'_'.$data->part.'_text') !!}
            </div>
            <a class="sina-btn" href="{{getSetting($data->area_name.'_'.$data->part.'_link')}}">
                {{getSetting($data->area_name.'_'.$data->part.'_btn')}}
                <i class="ri-arrow-right-line"></i>
            </a>
        </div>
    </div>
</section>
