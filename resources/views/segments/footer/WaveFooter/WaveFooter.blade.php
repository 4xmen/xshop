@cache('wave_footer'. cacheNumber(), 90)
@php
    $key = $data->area_name.'_'.$data->part;
    $speeds = [];
    foreach (['speed' => '', 'speed2' => '2', 'speed3' => '3'] as $name => $suffix) {
        $value = getSetting($key.'_'.$name);
        if (is_numeric($value) && $value > 0) {
            $speeds[] = '--speed'.$suffix.':'.$value.'s';
        }
    }
@endphp
<footer class="WaveFooter live-setting" data-live="{{$key}}" style="{{implode(';', $speeds)}}">
    <svg class="wvf-waves" viewBox="0 24 150 28" preserveAspectRatio="none" aria-hidden="true">
        <defs>
            <path id="wvf-wave" d="M-160 44c30 0 58-18 88-18s58 18 88 18 58-18 88-18 58 18 88 18v44h-352z"/>
        </defs>
        <g>
            <use href="#wvf-wave" x="48" y="0"/>
            <use href="#wvf-wave" x="48" y="3"/>
            <use href="#wvf-wave" x="48" y="6"/>
        </g>
    </svg>
    <div class="wvf-band">
        <div class="{{gfx()['container']}} wvf-inner">
            <p class="wvf-copy">{{getSetting('copyright')}}</p>
            <ul class="wvf-social">
                @foreach(getSettingsGroup('social_') ?? [] as $k => $social)
                    <li>
                        <a href="{{$social}}" aria-label="{{$k}}">
                            <i class="ri-{{$k}}-line"></i>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</footer>
@endcache
