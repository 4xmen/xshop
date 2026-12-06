@php($dbMenu = getMenuBySetting($data->area_name.'_'.$data->part.'_menu'))
@php($dbItems = $dbMenu ? $dbMenu->items : collect())
@php($dbHalf = (int) floor(count($dbItems) / 2))
<nav id="DeebaMenu" class="live-setting" data-live="{{$data->area_name.'_'.$data->part}}" aria-label="{{__('Main menu')}}">
    <div class="{{gfx()['container']}} db-bar">
        {{-- Links split around the centered logo --}}
        <ul class="db-links db-start">
            @foreach($dbItems->slice(0, $dbHalf) as $item)
                <li><a href="{{$item->webUrl()}}">{{$item->title}}</a></li>
            @endforeach
        </ul>
        <a class="db-logo" id="deeba-logo-main" href="{{url('/')}}">
            <img src="{{asset('upload/images/'.(file_exists(public_path('upload/images/logo.png')) ? 'logo.png' : 'logo.svg'))}}" alt="{{config('app.name')}}">
        </a>
        <ul class="db-links db-end">
            @foreach($dbItems->slice($dbHalf) as $item)
                <li><a href="{{$item->webUrl()}}">{{$item->title}}</a></li>
            @endforeach
        </ul>

        {{-- Mobile toggle --}}
        <button type="button" class="db-toggle" id="deeba-toggle" aria-controls="deeba-sided" aria-expanded="false" aria-label="{{__('Menu')}}">
            <i class="ri-menu-line"></i>
        </button>
    </div>

    {{-- Mobile drawer --}}
    <ul class="db-drawer" id="deeba-sided">
        @foreach($dbItems as $item)
            <li><a href="{{$item->webUrl()}}">{{$item->title}}</a></li>
        @endforeach
    </ul>
</nav>
