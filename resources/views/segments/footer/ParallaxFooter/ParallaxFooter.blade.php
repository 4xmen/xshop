@cache('parallax_footer'. cacheNumber(), 90)
@php
    $key = $data->area_name.'_'.$data->part;
    $bg = 'upload/images/'.$data->area_name.'.'.$data->part.'.jpg';
@endphp
<footer class="ParallaxFooter live-setting" data-live="{{$key}}"
        @if(file_exists(public_path($bg))) style="--pf-image:url('{{asset($bg)}}')" @endif>
    <div class="{{gfx()['container']}}">

        {{-- Brand, links and extra text --}}
        <div class="pf-grid">
            <div class="pf-brand">
                <h3 class="pf-heading">{{config('app.name')}}</h3>
                <p>{{getSetting($key.'_text')}}</p>
            </div>
            <div class="pf-col">
                <h3 class="pf-heading">{{getSetting($key.'_title2')}}</h3>
                <ul class="pf-links">
                    @foreach(getGroupPostsBySetting($key.'_group', 5) as $post)
                        <li>
                            <a href="{{$post->webUrl()}}">{{$post->title}}</a>
                        </li>
                    @endforeach
                </ul>
            </div>
            <div class="pf-last">
                {!! getSetting($key.'_last') !!}
            </div>
        </div>

        {{-- Socials and copyright --}}
        <div class="pf-bottom">
            <p class="pf-copy">{{getSetting('copyright')}}</p>
            <ul class="pf-social">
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
