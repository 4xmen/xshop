@php($ssSlides = \App\Models\Slider::where('status',1)->get())
<section class="SliderSimple live-setting" data-live="{{$data->area_name.'_'.$data->part}}">
    <div class="ss-track">
        @foreach($ssSlides as $slider)
            <div class="ss-slide">
                <div class="ss-frame">
                    <img class="ss-img" src="{{$slider->imgUrl()}}" alt="{{strip_tags($slider->body)}}"
                         @if($loop->first) fetchpriority="high" @else loading="lazy" @endif>
                    <div class="{{gfx()['container']}} ss-caption">
                        <div class="ss-body">
                            {!! $slider->body !!}
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    @if($ssSlides->count() > 1)
        <div class="{{gfx()['container']}} ss-controls">
            <div class="ss-dots">
                @foreach($ssSlides as $slider)
                    <button type="button" class="ss-dot" aria-label="{{__('Slide')}} {{$loop->iteration}}"></button>
                @endforeach
            </div>
            <div class="ss-arrows">
                <button type="button" class="ss-arrow ss-prev" aria-label="{{__('Previous')}}">
                    <i class="ri-arrow-left-s-line"></i>
                </button>
                <button type="button" class="ss-arrow ss-next" aria-label="{{__('Next')}}">
                    <i class="ri-arrow-right-s-line"></i>
                </button>
            </div>
        </div>
    @endif
</section>
