@cache('fire_footer'. cacheNumber(), 90)
@php($key = $data->area_name.'_'.$data->part)
<footer class="FireFooter live-setting" data-live="{{$key}}">

    {{-- Animated bubbles --}}
    <div class="ff-bubbles" aria-hidden="true">
        @for($i = 1; $i <= 48; $i++)
            @php($r = fn($n) => fmod(abs(sin($i * 12.9898 + $n * 78.233)) * 43758.5453, 1))
            <span class="ff-bubble" style="--size:{{round(2 + $r(1) * 4, 2)}}rem;--distance:{{round(6 + $r(2) * 4, 2)}}rem;--position:{{round(-5 + $r(3) * 110, 2)}}%;--time:{{round(2 + $r(4) * 2, 2)}}s;--delay:{{round(-4 * $r(5), 2)}}s"></span>
        @endfor
    </div>
    <svg class="ff-filter" width="0" height="0" aria-hidden="true">
        <defs>
            <filter id="ff-blob">
                <feGaussianBlur in="SourceGraphic" stdDeviation="10" result="blur"/>
                <feColorMatrix in="blur" mode="matrix" values="1 0 0 0 0  0 1 0 0 0  0 0 1 0 0  0 0 0 19 -9" result="blob"/>
            </filter>
        </defs>
    </svg>

    <div class="ff-body">
        <div class="{{gfx()['container']}}">

            {{-- Brand, links and extra text --}}
            <div class="ff-grid">
                <div class="ff-brand">
                    <h3 class="ff-heading">{{config('app.name')}}</h3>
                    <p>{{getSetting($key.'_text')}}</p>
                </div>
                <div class="ff-col">
                    <h3 class="ff-heading">{{getSetting($key.'_title2')}}</h3>
                    <ul class="ff-links">
                        @foreach(getGroupPostsBySetting($key.'_group', 5) as $post)
                            <li>
                                <a href="{{$post->webUrl()}}">{{$post->title}}</a>
                            </li>
                        @endforeach
                    </ul>
                </div>
                <div class="ff-last">
                    {!! getSetting($key.'_last') !!}
                </div>
            </div>

            {{-- Socials and copyright --}}
            <div class="ff-bottom">
                <p class="ff-copy">{{getSetting('copyright')}}</p>
                <ul class="ff-social">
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
    </div>
</footer>
@endcache
