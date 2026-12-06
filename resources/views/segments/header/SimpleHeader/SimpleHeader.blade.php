<header class="SimpleHeader live-setting" data-live="{{$data->area_name.'_'.$data->part}}">
    <div class="{{gfx()['container']}} sh-inner">
        <span class="sh-accent" aria-hidden="true"></span>
        <h1 class="sh-title">{{$title}}</h1>
        @if(!empty($subtitle))
            <p class="sh-subtitle">{{$subtitle}}</p>
        @endif
    </div>
</header>
