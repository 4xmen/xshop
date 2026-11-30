@cache('follow_us'. cacheNumber(), 90)
@php($socials = getSettingsGroup('social_') ?? [])
<aside id="FollowUsSocial" class="FollowUsSocial live-setting" data-live="{{$data->area_name.'_'.$data->part}}"
       aria-label="{{__('Follow us')}}" @if(count($socials) === 0) hidden @endif>
    <span class="FollowUsSocial__label" aria-hidden="true">
        {{__("Follow us")}}
    </span>
    @foreach($socials as $k => $social)
        <a href="{{$social}}" class="FollowUsSocial__link" aria-label="{{ucfirst($k)}}">
            <i class="ri-{{$k}}-line" aria-hidden="true"></i>
        </a>
    @endforeach
</aside>
@endcache
