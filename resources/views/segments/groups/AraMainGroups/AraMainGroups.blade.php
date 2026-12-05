@php
    $key = $data->area_name.'_'.$data->part;
    $main = getGroupBySetting($key.'_group');
    $children = getSubGroupSetting($key.'_group');
@endphp
<section class="AraMainGroups live-setting" data-live="{{$key}}">
    <div class="{{gfx()['container']}}">
        <div class="ara-head">
            <h2 class="ara-title">{{getSetting($key.'_title')}}</h2>
            @if($main?->subtitle)
                <p class="ara-desc">{{$main->subtitle}}</p>
            @endif
        </div>
        <div class="ara-grid">
            @foreach($children as $group)
                <article class="ara-card">
                    <div class="ara-media">
                        <img src="{{$group->imgUrl()}}" alt="" loading="lazy">
                    </div>
                    <div class="ara-body">
                        <h3 class="ara-name">
                            <a href="{{$group->webUrl()}}">{{$group->name}}</a>
                        </h3>
                        @if($group->subtitle)
                            <p class="ara-sub">{{$group->subtitle}}</p>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
        @if($main)
            <div class="ara-foot">
                <a href="{{$main->webUrl()}}" class="ara-more">
                    {{getSetting($key.'_title')}}
                    <i class="ri-arrow-right-line"></i>
                </a>
            </div>
        @endif
    </div>
</section>
