@php($hasImage = !empty($category->image))
<section class="CategoryDescription live-setting" data-live="{{$data->area_name.'_'.$data->part}}">
    <div class="{{gfx()['container']}}">
        <div class="ctd-card @unless($hasImage) is-text-only @endunless">
            <div class="ctd-body">
                @if($category->parent)
                    <a class="ctd-parent" href="{{$category->parent->webUrl()}}">
                        <i class="ri-arrow-left-s-line" aria-hidden="true"></i>
                        {{$category->parent->name}}
                    </a>
                @endif
                <h1 class="ctd-title">{{$category->name}}</h1>
                @if(!empty($category->subtitle))
                    <p class="ctd-subtitle">{{$category->subtitle}}</p>
                @endif
                @if(!empty($category->description))
                    <p class="ctd-text">{{$category->description}}</p>
                @endif
            </div>
            @if($hasImage)
                <div class="ctd-media">
                    <img src="{{$category->imgUrl()}}" alt="{{$category->name}}">
                </div>
            @endif
        </div>
    </div>
</section>
