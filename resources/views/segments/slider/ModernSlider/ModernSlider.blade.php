@php($msKey = $data->area_name.'_'.$data->part)
@php($msSlides = \App\Models\Slider::where('status',1)->get())
<section class="ModernSlider live-setting" data-live="{{$msKey}}">
    <div class="{{gfx()['container']}}">
        <div class="ms-frame">
            <div class="ms-track">
                @foreach($msSlides as $slider)
                    @php($msData = $slider->dataz)
                    <div class="ms-slide">
                        <div class="ms-grid">
                            <div class="ms-content">
                                <span class="ms-eyebrow">{{str_pad($loop->iteration, 2, '0', STR_PAD_LEFT)}} / {{str_pad($loop->count, 2, '0', STR_PAD_LEFT)}}</span>
                                <div class="ms-body">
                                    {!! $slider->body !!}
                                </div>
                                @if(!empty($msData[$msKey.'_subtitle'] ?? null))
                                    <p class="ms-subtitle">{{$msData[$msKey.'_subtitle']}}</p>
                                @endif
                                @if(!empty($msData[$msKey.'_btn'] ?? null))
                                    <a class="ms-cta" href="{{fixUrlLang($msData[$msKey.'_link'] ?? '/')}}">
                                        {{$msData[$msKey.'_btn']}}
                                        <i class="ri-arrow-right-line"></i>
                                    </a>
                                @endif
                            </div>
                            <div class="ms-media">
                                <img src="{{$slider->imgUrl()}}" alt="{{strip_tags($slider->body)}}"
                                     @if($loop->first) fetchpriority="high" @else loading="lazy" @endif>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            @if($msSlides->count() > 1)
                <div class="ms-controls">
                    <button type="button" class="ms-arrow ms-prev" aria-label="{{__('Previous')}}">
                        <i class="ri-arrow-left-line"></i>
                    </button>
                    <div class="ms-dots">
                        @foreach($msSlides as $slider)
                            <button type="button" class="ms-dot" aria-label="{{__('Slide')}} {{$loop->iteration}}"></button>
                        @endforeach
                    </div>
                    <button type="button" class="ms-arrow ms-next" aria-label="{{__('Next')}}">
                        <i class="ri-arrow-right-line"></i>
                    </button>
                </div>
            @endif
        </div>
    </div>
</section>
