@cache('simple_footer'. cacheNumber(), 90)
@php($key = $data->area_name.'_'.$data->part)
<section class="SimpleFooter live-setting" data-live="{{$key}}">
    <div class="{{gfx()['container']}}">

        {{-- Link columns and extra text --}}
        <div class="smf-grid">
            @foreach([1, 2] as $i)
                <div class="smf-col">
                    <h3 class="smf-heading">{{getSetting($key.'_title'.$i)}}</h3>
                    <ul class="smf-links">
                        @foreach(getGroupPostsBySetting($key.'_group'.$i, 5) as $post)
                            <li>
                                <a href="{{$post->webUrl()}}">{{$post->title}}</a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
            <div class="smf-last">
                {!! getSetting($key.'_last') !!}
            </div>
        </div>

        {{-- Socials and copyright --}}
        <div class="smf-bottom">
            <p class="smf-copy">{{getSetting('copyright')}}</p>
            <ul class="smf-social">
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
</section>
@endcache
