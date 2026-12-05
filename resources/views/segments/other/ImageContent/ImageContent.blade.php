@php($key = $data->area_name.'_'.$data->part)
@php($image = 'upload/images/'.$data->area_name.'.'.$data->part.'.jpg')
<section class="ImageContent live-setting" data-live="{{$key}}">
    <div class="{{gfx()['container']}}">
        <div class="imc-frame">
            @if(file_exists(public_path($image)))
                <img class="imc-bg" src="{{asset($image)}}" alt="" loading="lazy">
            @endif
            <div class="imc-content">
                <h2 class="imc-title">{{getSetting($key.'_title')}}</h2>
                <div class="imc-text">
                    {!! getSetting($key.'_subtitle') !!}
                </div>
                @if(!empty(getSetting($key.'_btn')))
                    <a href="{{getSetting($key.'_link')}}" class="imc-btn">
                        {{getSetting($key.'_btn')}}
                        <i class="ri-arrow-right-line"></i>
                    </a>
                @endif
            </div>
        </div>
    </div>
</section>
