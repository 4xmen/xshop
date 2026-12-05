@cache('follow_us'. cacheNumber(), 90)
<aside id="FollowUsSocial" class="fus" aria-label="{{__("Follow us")}}">
    <span class="fus-label">{{__("Follow us")}}</span>
    <span class="fus-line" aria-hidden="true"></span>
    @foreach(getSettingsGroup('social_') ?? [] as $k => $social)
        <a href="{{$social}}" aria-label="{{ucfirst($k)}}" title="{{ucfirst($k)}}">
            <i class="ri-{{$k}}-line"></i>
        </a>
    @endforeach
</aside>
@endcache
