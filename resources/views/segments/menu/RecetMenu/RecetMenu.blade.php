<nav id="RecetMenu" class="live-setting" data-live="{{$data->area_name.'_'.$data->part}}" aria-label="{{__('Main menu')}}">
    <div class="rc-card">
        {{-- Mobile toggle --}}
        <button type="button" class="rc-icon rc-toggle" id="rect-toggle" aria-controls="rc-links" aria-expanded="false" aria-label="{{__('Menu')}}">
            <i class="ri-menu-line"></i>
        </button>

        {{-- Menu links --}}
        <ul class="rc-links" id="rc-links">
            @foreach(getMenuBySettingItems($data->area_name.'_'.$data->part.'_menu') as $item)
                @if($item->dest == null || $item->dest->hide == 0)
                    <li>
                        <a href="{{$item->webUrl()}}">
                            @if(!empty($item->icon))
                                <i class="{{$item->icon}}"></i>
                            @endif
                            {{$item->title}}
                        </a>
                    </li>
                @endif
            @endforeach
        </ul>

        {{-- Cart, account and language links --}}
        <div class="rc-actions">
            <a href="{{route('client.card')}}" class="rc-icon" aria-label="{{__('Cart')}}">
                <i class="ri-shopping-bag-3-line"></i>
                <span class="rc-badge card-count">@if(cardCount() > 0){{cardCount()}}@endif</span>
            </a>
            <a href="{{auth('customer')->check() ? route('client.profile') : route('client.sign-in')}}" class="rc-icon" aria-label="{{__('Profile')}}">
                <i class="ri-user-3-line"></i>
            </a>
            @if(config('app.xlang.active'))
                @foreach(\App\Models\XLang::all() as $lang)
                    @if($lang->tag != app()->getLocale())
                        <a href="/{{$lang->tag}}" class="rc-icon" hreflang="{{$lang->tag}}" title="{{$lang->name}}">
                            {{$lang->emoji}}
                        </a>
                    @endif
                @endforeach
            @endif
        </div>
    </div>
</nav>
