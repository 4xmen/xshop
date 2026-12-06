<section class="BottomPanel live-setting" data-live="{{$data->area_name.'_'.$data->part}}">
    <nav class="bp-dock" aria-label="{{__("menu")}}">
        <ul>
            @foreach(getMenuBySettingItems($data->area_name.'_'.$data->part.'_menu') as $item)
                <li>
                    <a href="{{$item->webUrl()}}" title="{{$item->title}}"
                       @if(url()->current() == $item->webUrl()) class="is-active" aria-current="page" @endif>
                        <i class="{{$item->icon ?: 'ri-link'}}"></i>
                        <span>{{$item->title}}</span>
                    </a>
                </li>
            @endforeach
        </ul>
    </nav>
</section>
