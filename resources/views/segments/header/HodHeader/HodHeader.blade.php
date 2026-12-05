<section class="HodHeader live-setting" data-live="{{$data->area_name.'_'.$data->part}}">
    <div class="{{gfx()['container']}} hh-inner">
        <div class="hh-text">
            <h1 class="hh-title">{{$title}}</h1>
            @if(!empty($subtitle))
                <p class="hh-subtitle">{{$subtitle}}</p>
            @endif
        </div>
        <a class="hh-logo" href="{{url('/')}}">
            <img src="{{asset('upload/images/'.(file_exists(public_path('upload/images/logo.png')) ? 'logo.png' : 'logo.svg'))}}" alt="{{config('app.name')}}">
        </a>
    </div>
</section>
