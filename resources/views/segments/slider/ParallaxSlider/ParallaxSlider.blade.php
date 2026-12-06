@php($psKey = $data->area_name.'_'.$data->part)
@php($psSlides = \App\Models\Slider::where('status',1)->get())
<section class="ParallaxSlider live-setting" data-live="{{$psKey}}">
    <div class="ps-track">
        @foreach($psSlides as $slider)
            @php($psData = $slider->dataz)
            <div class="ps-slide">
                <div class="ps-frame">
                    <div class="ps-bg" style="background-image: url('{{$slider->imgUrl()}}')" role="img"
                         aria-label="{{strip_tags($slider->body)}}"></div>
                    <div class="{{gfx()['container']}} ps-inner">
                        <div class="ps-card">
                            <div class="ps-body">
                                {!! $slider->body !!}
                            </div>
                            @if(!empty($psData[$psKey.'_subtitle'] ?? null))
                                <p class="ps-subtitle">{{$psData[$psKey.'_subtitle']}}</p>
                            @endif
                            @if(!empty($psData[$psKey.'_btn'] ?? null))
                                <a class="ps-cta" href="{{fixUrlLang($psData[$psKey.'_link'] ?? '/')}}">
                                    {{$psData[$psKey.'_btn']}}
                                    <i class="ri-arrow-right-line"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    @if($psSlides->count() > 1)
        <div class="ps-dots">
            @foreach($psSlides as $slider)
                <button type="button" class="ps-dot" aria-label="{{__('Slide')}} {{$loop->iteration}}"></button>
            @endforeach
        </div>
    @endif
</section>
