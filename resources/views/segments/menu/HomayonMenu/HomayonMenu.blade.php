@php($hmKey = $data->area_name.'_'.$data->part)
@php($hmItems = collect(getMenuBySettingItems($hmKey.'_menu')))
@php($hmHalf = (int) floor($hmItems->count() / 2))
<header class="HomayonMenu live-setting" data-live="{{$hmKey}}">
    <div class="hm-shell">
        {{-- Utility strip: social links, account, cart and shop button --}}
        <div class="hm-top">
            <div class="{{gfx()['container']}} hm-top-inner">
                <ul class="hm-social">
                    @foreach(getSettingsGroup('social_')??[] as $k => $social)
                        <li>
                            <a href="{{$social}}" aria-label="{{$k}}" target="_blank" rel="noopener">
                                <i class="ri-{{$k}}-line"></i>
                            </a>
                        </li>
                    @endforeach
                </ul>
                <div class="hm-utils">
                    <button type="button" class="hm-icon" data-bs-toggle="modal" data-bs-target="#homa-search" aria-label="{{__('Search')}}">
                        <i class="ri-search-line"></i>
                    </button>
                    <a class="hm-icon" href="{{auth('customer')->check() ? route('client.profile') : route('client.sign-in')}}" aria-label="{{__('Profile')}}">
                        <i class="ri-user-3-line"></i>
                    </a>
                    <a class="hm-icon" href="{{route('client.card')}}" aria-label="{{__('Cart')}}">
                        <i class="ri-shopping-bag-3-line"></i>
                        <span class="hm-badge card-count">@if(cardCount() > 0){{cardCount()}}@endif</span>
                    </a>
                    @if(getSetting($hmKey.'_btn'))
                        <a href="{{route('client.products')}}" class="hm-shop">
                            {{getSetting($hmKey.'_title')}}
                        </a>
                    @endif
                </div>
            </div>
        </div>

        {{-- Main bar: links split around the logo badge --}}
        <div class="hm-main">
            <div class="{{gfx()['container']}} hm-main-inner">
                <button type="button" class="hm-icon hm-toggle" id="homa-toggle-menu" aria-controls="hm-drawer" aria-expanded="false" aria-label="{{__('Menu')}}">
                    <i class="ri-menu-line"></i>
                </button>
                <nav class="hm-nav hm-nav-start" aria-label="{{__('Main menu')}}">
                    @include('segments.menu.HomayonMenu.inc.links', ['hmList' => $hmItems->slice(0, $hmHalf)])
                </nav>
                <a class="hm-logo" href="{{route('client.welcome')}}">
                    <img src="{{asset('upload/images/'.(file_exists(public_path('upload/images/logo.png')) ? 'logo.png' : 'logo.svg'))}}" alt="{{config('app.name')}}">
                </a>
                <nav class="hm-nav hm-nav-end" aria-label="{{__('Main menu')}}">
                    @include('segments.menu.HomayonMenu.inc.links', ['hmList' => $hmItems->slice($hmHalf)])
                </nav>
                <a class="hm-icon hm-cart-mobile" href="{{route('client.card')}}" aria-label="{{__('Cart')}}">
                    <i class="ri-shopping-bag-3-line"></i>
                    <span class="hm-badge card-count">@if(cardCount() > 0){{cardCount()}}@endif</span>
                </a>
            </div>
        </div>
    </div>

    {{-- Mobile drawer --}}
    <div class="hm-drawer" id="hm-drawer">
        <div class="hm-drawer-head">
            <img src="{{asset('upload/images/'.(file_exists(public_path('upload/images/logo.png')) ? 'logo.png' : 'logo.svg'))}}" alt="{{config('app.name')}}">
            <button type="button" class="hm-icon hm-close" aria-label="{{__('Close')}}">
                <i class="ri-close-line"></i>
            </button>
        </div>
        <form action="{{route('client.search')}}" class="hm-search" role="search">
            <i class="ri-search-line"></i>
            <input type="search" name="q" placeholder="{{__('Search')}}..." aria-label="{{__('Search')}}">
        </form>
        @include('segments.menu.HomayonMenu.inc.links', ['hmList' => $hmItems])
        <div class="hm-drawer-foot">
            @if(getSetting($hmKey.'_btn'))
                <a href="{{route('client.products')}}" class="hm-shop">
                    {{getSetting($hmKey.'_title')}}
                </a>
            @endif
            <a class="hm-account" href="{{auth('customer')->check() ? route('client.profile') : route('client.sign-in')}}">
                <i class="ri-user-3-line"></i>
                {{auth('customer')->check() ? __('Profile') : __('Login')}}
            </a>
        </div>
    </div>
    <div class="hm-backdrop"></div>
</header>

{{-- Search modal --}}
<div class="modal fade hm-search-modal" id="homa-search" tabindex="-1" aria-labelledby="homa-search-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{route('client.search')}}" class="hm-modal-form" role="search">
                <label class="visually-hidden" id="homa-search-title" for="homa-search-q">{{__("Search")}}</label>
                <i class="ri-search-line"></i>
                <input type="search" name="q" id="homa-search-q" placeholder="{{__('Search')}}..." autocomplete="off">
                <button type="button" class="hm-modal-close" data-bs-dismiss="modal" aria-label="{{__('Close')}}">
                    <i class="ri-close-line"></i>
                </button>
            </form>
        </div>
    </div>
</div>
