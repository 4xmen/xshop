<header class="ParallaxHeaderPin live-setting" data-live="{{$data->area_name.'_'.$data->part}}"
        style="background-image: url('{{$bg??asset('upload/images/'.$part->area_name . '.' . $part->part.'.jpg')}}')">
    <div class="{{gfx()['container']}} pp-inner">
        <span class="pp-accent" aria-hidden="true"></span>
        <h1 class="pp-title">{{$title}}</h1>
        @if(!empty($subtitle))
            <p class="pp-subtitle">{{$subtitle}}</p>
        @endif
    </div>
    {{-- Rounded sheet the page content sits on --}}
    <div class="{{gfx()['container']}}">
        <div class="pp-sheet"></div>
    </div>
</header>
