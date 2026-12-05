@php($svKey = $data->area_name.'_'.$data->part)
<section class="SarvMenu live-setting" data-live="{{$svKey}}">
    <div class="sv-shell">
        {{-- Logo, search and actions --}}
        <div class="{{gfx()['container']}} sv-top">
            <button type="button" class="sv-icon sv-toggle" id="sarv-toggle" aria-controls="sarv-responsive-menu" aria-expanded="false" aria-label="{{__('Menu')}}">
                <i class="ri-menu-line"></i>
            </button>
            <a class="sv-logo" href="{{url('/')}}">
                <img src="{{asset('upload/images/logo.svg')}}" alt="{{config('app.name')}}">
            </a>
            <form action="{{route('client.search')}}" class="sv-search" role="search">
                <i class="ri-search-line"></i>
                <input type="search" name="q" class="live-search" placeholder="{{__("Search")}}..." aria-label="{{__('Search')}}" autocomplete="off">
            </form>
            <div class="sv-actions">
                @if(auth('customer')->check())
                    <a href="{{route('client.profile')}}" class="sv-account" aria-label="{{__('Profile')}}">
                        <i class="ri-user-3-line"></i>
                        <span>{{__("Profile")}}</span>
                    </a>
                @else
                    <a href="{{route('client.sign-in')}}" class="sv-account" aria-label="{{__('Login')}}">
                        <i class="ri-login-box-line"></i>
                        <span>{{__("Login")}} / {{__('Register')}}</span>
                    </a>
                @endif
                <span class="sv-divider"></span>
                <a href="{{route('client.card')}}" class="sv-icon live-card-show" data-url="{{route('client.card.items')}}" aria-label="{{__('Cart')}}">
                    <i class="ri-shopping-cart-2-line"></i>
                    <span class="sv-badge card-count">@if(cardCount() > 0){{cardCount()}}@endif</span>
                </a>
            </div>
        </div>

        {{-- Category navigation, a side drawer on small screens --}}
        <div class="sv-nav-row">
            <div class="{{gfx()['container']}} sv-nav-inner">
                <nav class="sv-drawer" id="sarv-responsive-menu" aria-label="{{__('Main menu')}}">
                    <div class="sv-drawer-head">
                        <img src="{{asset('upload/images/logo.svg')}}" alt="{{config('app.name')}}">
                        <button type="button" class="sv-icon sv-close" aria-label="{{__('Close')}}">
                            <i class="ri-close-line"></i>
                        </button>
                    </div>
                    <ul class="sv-links">
                        @foreach(getMenuBySettingItems($svKey.'_menu') as $item)
                            @php($svSubs = ($item->meta == null && $item->dest != null && in_array($item->menuable_type, [\App\Models\Group::class, \App\Models\Category::class])) ? $item->dest->children()->where('hide',false)->get() : collect())
                            <li class="sv-item @if($svSubs->count()) has-panel @endif">
                                <a class="sv-link" href="{{$item->webUrl()}}">
                                    {{$item->title}}
                                    @if($svSubs->count())
                                        <i class="ri-arrow-down-s-line sv-caret"></i>
                                    @endif
                                </a>
                                @if($svSubs->count())
                                    <button type="button" class="sv-expand" aria-expanded="false" aria-label="{{$item->title}}">
                                        <i class="ri-arrow-down-s-line"></i>
                                    </button>
                                    <div class="sv-panel">
                                        <a class="sv-panel-all" href="{{$item->webUrl()}}">
                                            {{__("Find more")}} {{$item->title}}
                                            <i class="ri-arrow-right-s-line"></i>
                                        </a>
                                        <div class="sv-panel-grid">
                                            @foreach($svSubs as $itm)
                                                <div class="sv-group">
                                                    <a class="sv-group-title" href="{{$itm->webUrl()}}">
                                                        @if(!empty($itm->icon))
                                                            <i class="{{$itm->icon}}"></i>
                                                        @endif
                                                        {{$itm->name}}
                                                    </a>
                                                    <ul>
                                                        @foreach($itm->children()->where('hide',false)->get() as $im)
                                                            <li>
                                                                <a href="{{$im->webUrl()}}">{{$im->name}}</a>
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </nav>
                @if(!empty(getSetting($svKey.'_title')))
                    <a href="{{getSetting($svKey.'_link')}}" class="sv-extra">
                        <i class="{{getSetting($svKey.'_icon')}}"></i>
                        {{getSetting($svKey.'_title')}}
                    </a>
                @endif
            </div>
        </div>
    </div>
    <div class="sv-backdrop"></div>
</section>
