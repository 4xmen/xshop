@php($dtKey = $data->area_name.'_'.$data->part)
@php($dtSlides = \App\Models\Slider::where('status',1)->get())
<section class="DowntownSlider live-setting" data-live="{{$dtKey}}">
    <div class="dt-track">
        @foreach($dtSlides as $slider)
            @php($dtData = $slider->dataz)
            @php($dtRing = 'dt-ring-'.$dtKey.'-'.$slider->id)
            <div class="dt-slide">
                <div class="dt-grid">
                    <div class="dt-media">
                        <img src="{{$slider->imgUrl()}}" alt="{{strip_tags($slider->body)}}"
                             @if($loop->first) fetchpriority="high" @else loading="lazy" @endif>
                    </div>
                    <div class="dt-content">
                        {{-- Rotating circle text on the seam --}}
                        @if(!empty($dtData[$dtKey.'_circle'] ?? null))
                            <div class="dt-badge" aria-hidden="true">
                                <svg class="dt-ring" viewBox="0 0 200 200">
                                    <defs>
                                        <path id="{{$dtRing}}" d="M100,100 m-80,0 a80,80 0 1,1 160,0 a80,80 0 1,1 -160,0"/>
                                    </defs>
                                    <text>
                                        <textPath href="#{{$dtRing}}" textLength="490" lengthAdjust="spacing">{{\Illuminate\Support\Str::limit($dtData[$dtKey.'_circle'], 44, '')}} •</textPath>
                                    </text>
                                </svg>
                                <img class="dt-thumb" src="{{$slider->imgUrl()}}" alt="" loading="lazy">
                            </div>
                        @endif
                        <div class="dt-text">
                            <div class="dt-body">
                                {!! $slider->body !!}
                            </div>
                            @if(!empty($dtData[$dtKey.'_subtitle'] ?? null))
                                <p class="dt-subtitle">{{$dtData[$dtKey.'_subtitle']}}</p>
                            @endif
                            @if(!empty($dtData[$dtKey.'_btn'] ?? null))
                                <a class="dt-cta" href="{{fixUrlLang($dtData[$dtKey.'_link'] ?? '/')}}">
                                    {{$dtData[$dtKey.'_btn']}}
                                    <i class="ri-arrow-right-up-line"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    @if($dtSlides->count() > 1)
        <div class="dt-controls">
            <button type="button" class="dt-arrow dt-prev" aria-label="{{__('Previous')}}">
                <i class="ri-arrow-left-line"></i>
            </button>
            <span class="dt-count"><b class="dt-current">01</b> / {{str_pad($dtSlides->count(), 2, '0', STR_PAD_LEFT)}}</span>
            <button type="button" class="dt-arrow dt-next" aria-label="{{__('Next')}}">
                <i class="ri-arrow-right-line"></i>
            </button>
        </div>
    @endif
</section>
