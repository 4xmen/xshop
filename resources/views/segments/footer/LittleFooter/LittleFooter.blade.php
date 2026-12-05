@php($key = $data->area_name.'_'.$data->part)
<section class="LittleFooter live-setting" data-live="{{$key}}">
    <div class="{{gfx()['container']}} ltf-bar">
        <p class="ltf-copy">{{getSetting('copyright')}}</p>
        <ul class="ltf-social">
            @foreach(getSettingsGroup('social_') ?? [] as $k => $social)
                <li>
                    <a href="{{$social}}" aria-label="{{$k}}">
                        <i class="ri-{{$k}}-line"></i>
                    </a>
                </li>
            @endforeach
        </ul>
        <div class="ltf-text">
            {!! getSetting($key.'_text') !!}
        </div>
    </div>
</section>
