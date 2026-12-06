@php($hasImage = !empty($group->image))
<section class="GroupDescription live-setting" data-live="{{$data->area_name.'_'.$data->part}}">
    <div class="{{gfx()['container']}}">
        <div class="grd-banner @unless($hasImage) is-plain @endunless">
            @if($hasImage)
                <img class="grd-bg" src="{{$group->imgUrl()}}" alt="">
            @endif
            <div class="grd-head">
                @if($group->parent)
                    <a class="grd-parent" href="{{$group->parent->webUrl()}}">{{$group->parent->name}}</a>
                @endif
                <h1 class="grd-title">{{$group->name}}</h1>
                @if(!empty($group->subtitle))
                    <p class="grd-subtitle">{{$group->subtitle}}</p>
                @endif
            </div>
        </div>
        @if(!empty(strip_tags($group->description)))
            <div class="grd-text">
                {!! $group->description !!}
            </div>
        @endif
    </div>
</section>
