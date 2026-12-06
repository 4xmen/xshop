<section id="AparatGallery" class="content live-setting" data-live="{{$data->area_name.'_'.$data->part}}">
    @php($images = $gallery->images)
    <div class="{{gfx()['container']}}">
        {{-- Title, when no default header shows it --}}
        @if(!findArea($data->area_name, $gallery)?->use_default)
            <h1 class="ap-title">{{$gallery->title}}</h1>
        @endif

        @if($images->count() > 0)
            {{-- Stage --}}
            <figure class="ap-stage">
                <img src="{{$images->first()->imgOriginalUrl()}}" id="aparat-main-image" alt="{{$images->first()->title}}">
                @if($images->count() > 1)
                    <button type="button" class="ap-arrow" data-step="-1" aria-label="{{__("Previous")}}">
                        <i class="ri-arrow-left-s-line" aria-hidden="true"></i>
                    </button>
                    <button type="button" class="ap-arrow" data-step="1" aria-label="{{__("Next")}}">
                        <i class="ri-arrow-right-s-line" aria-hidden="true"></i>
                    </button>
                @endif
                <figcaption class="ap-bar">
                    <span class="ap-count"><b class="ap-current">1</b> / {{$images->count()}}</span>
                    <span class="ap-caption">{{$images->first()->title}}</span>
                    <button type="button" class="ap-zoom" aria-label="{{__("Gallery")}}">
                        <i class="ri-fullscreen-line" aria-hidden="true"></i>
                    </button>
                </figcaption>
            </figure>

            {{-- Thumbnails --}}
            <div class="aparat-list" role="list">
                @foreach($images as $image)
                    <div class="aparat-item" role="listitem">
                        <a class="aparat-link gallery-image {{$loop->first ? 'is-active' : ''}}"
                           href="{{$image->imgOriginalUrl()}}" data-title="{{$image->title}}"
                           aria-label="{{$image->title ?: __("Image").' '.($loop->index + 1)}}"
                           @if($loop->first) aria-current="true" @endif>
                            <img src="{{$image->imgurl()}}" alt="{{$image->title}}" loading="lazy">
                        </a>
                    </div>
                @endforeach
            </div>
        @endif

        {{-- Description --}}
        @if(trim(strip_tags((string)$gallery->description)) != '')
            <div class="ap-text">{!! $gallery->description !!}</div>
        @endif
    </div>
</section>
