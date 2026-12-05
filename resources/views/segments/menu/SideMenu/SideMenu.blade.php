@php($smMenu = getMenuBySetting($data->area_name.'_'.$data->part.'_menu'))
<nav id="SideMenu" class="live-setting" data-live="{{$data->area_name.'_'.$data->part}}" aria-label="{{__('Main menu')}}">
    {{-- Logo and mobile toggle --}}
    <div class="sm-head">
        <a class="sm-logo" id="side-menu-logo" href="{{url('/')}}">
            <img src="{{asset('upload/images/logo.svg')}}" alt="{{config('app.name')}}">
        </a>
        <button type="button" class="sm-toggle" id="side-menu-btn" aria-controls="sm-body" aria-expanded="false" aria-label="{{__('Menu')}}">
            <i class="ri-menu-line"></i>
        </button>
    </div>

    <div class="sm-body" id="sm-body">
        {{-- Menu links --}}
        <ul class="sm-links">
            @foreach($smMenu ? $smMenu->items : [] as $item)
                <li>
                    <a href="{{$item->webUrl()}}">
                        @if(!empty($item->icon))
                            <i class="{{$item->icon}}"></i>
                        @endif
                        {{$item->title}}
                    </a>
                </li>
            @endforeach
        </ul>

        {{-- Custom text from settings --}}
        @if(!empty(getSetting($data->area_name.'_'.$data->part.'_text')))
            <div class="sm-content" id="side-menu-content">
                {!! getSetting($data->area_name.'_'.$data->part.'_text') !!}
            </div>
        @endif
    </div>
</nav>
