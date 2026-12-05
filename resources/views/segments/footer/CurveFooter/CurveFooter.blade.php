@php($key = $data->area_name.'_'.$data->part)
<section class="CurveFooter live-setting" data-live="{{$key}}">
    <div class="{{gfx()['container']}} cvf-body">
        <a href="{{route('client.welcome')}}" class="cvf-logo">
            <img src="{{asset('upload/images/'.(file_exists(public_path('upload/images/logo.png')) ? 'logo.png' : 'logo.svg'))}}" alt="{{config('app.name')}}">
        </a>
        <div class="cvf-text">
            {!! getSetting($key.'_text') !!}
        </div>
        <ul class="cvf-social">
            @foreach(getSettingsGroup('social_') ?? [] as $k => $social)
                <li>
                    <a href="{{$social}}" aria-label="{{$k}}">
                        <i class="ri-{{$k}}-line"></i>
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
    <div class="cvf-copy">
        <div class="{{gfx()['container']}}">
            {{getSetting('copyright')}}
        </div>
    </div>
</section>
