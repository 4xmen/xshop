@php($hasImage = !empty($creator->image))
<section class="DefaultCreator live-setting" data-live="{{$data->area_name.'_'.$data->part}}">
    <div class="{{gfx()['container']}}">
        <div class="dcr-card">
            <div class="dcr-logo @unless($hasImage) is-empty @endunless">
                @if($hasImage)
                    <img src="{{$creator->imgUrl()}}" alt="{{$creator->name}}">
                @else
                    <span aria-hidden="true">{{mb_substr($creator->name, 0, 1)}}</span>
                @endif
            </div>
            <div class="dcr-body">
                <h1 class="dcr-name">{{$creator->name}}</h1>
                @if(!empty($creator->subtitle))
                    <p class="dcr-subtitle">{{$creator->subtitle}}</p>
                @endif
                @if(!empty($creator->description))
                    <p class="dcr-text">{{$creator->description}}</p>
                @endif
            </div>
        </div>
    </div>
</section>
