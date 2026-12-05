@php($bmItems = getMenuBySettingItems($data->area_name.'_'.$data->part.'_menu'))
<section class="BahmanMenu live-setting" data-live="{{$data->area_name.'_'.$data->part}}">
    <div class="{{gfx()['container']}} bm-bar">
        {{-- Mobile toggle and logo --}}
        <button type="button" class="bm-icon bm-toggle" id="bahman-toggle" aria-controls="bahman-modal" aria-expanded="false" aria-label="{{__('Menu')}}">
            <i class="ri-menu-2-line"></i>
        </button>
        <a class="bm-logo" href="{{route('client.welcome')}}">
            <img src="{{asset('upload/images/logo.svg')}}" class="logo-behnam" alt="{{config('app.name')}}">
        </a>

        {{-- Links, a side drawer on small screens --}}
        <div class="bm-drawer" id="bahman-modal">
            <div class="bm-drawer-head">
                <img src="{{asset('upload/images/logo.svg')}}" alt="{{config('app.name')}}">
                <button type="button" class="bm-icon bm-close" aria-label="{{__('Close')}}">
                    <i class="ri-close-line"></i>
                </button>
            </div>
            <form action="{{route('client.search')}}" class="bm-search" role="search">
                <i class="ri-search-line"></i>
                <input type="search" name="q" placeholder="{{__('Search')}}..." aria-label="{{__('Search')}}">
            </form>
            <ul class="bm-links" id="bahman-desktop">
                @foreach($bmItems as $item)
                    @if($item->dest == null || !$item->hide)
                        @php($bmSubs = ($item->dest != null && method_exists($item->dest,'children')) ? $item->dest->children()->where('hide',0)->get() : collect())
                        <li class="bm-item @if($bmSubs->count()) has-sub @endif">
                            <a class="bm-link" href="{{$item->webUrl()}}">
                                @if(!empty($item->icon))
                                    <i class="{{$item->icon}}"></i>
                                @endif
                                {{$item->title}}
                                @if($bmSubs->count())
                                    <i class="ri-arrow-down-s-line bm-caret"></i>
                                @endif
                            </a>
                            @if($bmSubs->count())
                                <button type="button" class="bm-expand" aria-expanded="false" aria-label="{{$item->title}}">
                                    <i class="ri-arrow-down-s-line"></i>
                                </button>
                                <ul class="bm-sub">
                                    @foreach($bmSubs as $subitem)
                                        <li>
                                            <a href="{{$subitem->webUrl()}}">
                                                <i class="{{$subitem->icon??'ri-arrow-right-s-line'}}"></i>
                                                {{$subitem->name}}
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </li>
                    @endif
                @endforeach
            </ul>
        </div>

        {{-- Cart, account and language links --}}
        <div class="bm-actions">
            <a href="{{route('client.card')}}" class="bm-icon" aria-label="{{__('Cart')}}">
                <i class="ri-shopping-bag-3-line"></i>
                <span class="bm-badge card-count">@if(cardCount() > 0){{cardCount()}}@endif</span>
            </a>
            <a href="{{auth('customer')->check() ? route('client.profile') : route('client.sign-in')}}" class="bm-icon" aria-label="{{__('Profile')}}">
                <i class="ri-user-3-line"></i>
            </a>
            @if(config('app.xlang.active'))
                @foreach(\App\Models\XLang::all() as $lang)
                    @if($lang->tag != app()->getLocale())
                        <a href="/{{$lang->tag}}" class="bm-icon bm-lang" hreflang="{{$lang->tag}}" title="{{$lang->name}}">
                            {{$lang->emoji}}
                        </a>
                    @endif
                @endforeach
            @endif
        </div>
    </div>
    <div class="bm-backdrop"></div>
</section>
