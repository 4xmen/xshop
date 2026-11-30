@php
    $visibility = partSetting($data, 'visibility', 'always');
    $current = rtrim(url()->current(), '/');
@endphp
<nav @class(['BottomPanel', 'live-setting', 'BottomPanel--mobile' => $visibility === 'mobile'])
     data-live="{{$data->area_name.'_'.$data->part}}" aria-label="{{__('Quick links')}}">
    <ul class="BottomPanel__list">
        @foreach(getMenuBySettingItems($data->area_name.'_'.$data->part.'_menu') as $item)
            @php
                $url = rescue(fn () => $item->webUrl(), '#', false);
                $active = filled($url) && $url !== '#' && rtrim(url($url), '/') === $current;
            @endphp
            <li class="BottomPanel__item">
                <a href="{{$url}}" title="{{$item->title}}" @class(['BottomPanel__link', 'is-active' => $active])
                   @if($active) aria-current="page" @endif>
                    <i class="{{$item->icon}}" aria-hidden="true"></i>
                    <span class="BottomPanel__label">{{$item->title}}</span>
                </a>
            </li>
        @endforeach
    </ul>
</nav>
