<section class="GallaryGrid content live-setting" data-live="{{$data->area_name.'_'.$data->part}}">
    @php($images = $gallery->images)
    <div class="{{gfx()['container']}}">
        {{-- Title, when no default header shows it --}}
        @if(!findArea($data->area_name, $gallery)?->use_default)
            <h1 class="gg-title">{{$gallery->title}}</h1>
        @endif

        {{-- Intro --}}
        <div class="gg-intro">
            @if(trim(strip_tags((string)$gallery->description)) != '')
                <div class="gg-text">{!! $gallery->description !!}</div>
            @endif
            <ul class="gg-meta">
                <li>
                    <i class="ri-image-2-line" aria-hidden="true"></i>
                    {{number_format($images->count())}} {{__("Images")}}
                </li>
                <li>
                    <i class="ri-eye-line" aria-hidden="true"></i>
                    {{number_format($gallery->view)}} {{__("Visits")}}
                </li>
            </ul>
        </div>

        {{-- Image grid --}}
        @if($images->count() > 0)
            <div class="gg-grid">
                @foreach($images as $image)
                    <a class="gg-item gallery-image" href="{{$image->imgOriginalUrl()}}"
                       data-gallery="{{$gallery->slug}}" data-title="{{$image->title}}"
                       aria-label="{{$image->title ?: __("Image").' '.($loop->index + 1)}}">
                        <img src="{{$loop->first ? $image->imgOriginalUrl() : $image->imgurl()}}"
                             alt="{{$image->title}}" loading="{{$loop->first ? 'eager' : 'lazy'}}">
                        <span class="gg-cap">
                            @if($image->title)
                                <span>{{$image->title}}</span>
                            @endif
                            <i class="ri-zoom-in-line" aria-hidden="true"></i>
                        </span>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</section>
