@php($aplKey = $data->area_name.'_'.$data->part)
<nav id="AplMenu" class="live-setting" data-live="{{$aplKey}}" aria-label="{{__('Main menu')}}">
    <div class="apl-bar">
        <div class="{{gfx()['container']}} apl-inner">
            {{-- Logo --}}
            <a class="apl-logo" id="logo-menu" href="{{url('/')}}">
                <img src="{{asset('upload/images/logo.svg')}}" alt="{{config('app.name')}}" width="32" height="32">
            </a>

            {{-- Menu links, a mega panel for groups and categories --}}
            <ul class="apl-links" id="apl-links">
                @foreach(getMenuBySettingItems($aplKey.'_menu') as $item)
                    @php($hasPanel = $item->meta == null && $item->dest != null && in_array($item->menuable_type, [\App\Models\Group::class, \App\Models\Category::class]))
                    <li class="apl-item @if($hasPanel) has-panel @endif">
                        <a class="apl-link" href="{{$item->webUrl()}}">
                            {{$item->title}}
                        </a>
                        @if($hasPanel)
                            <button type="button" class="apl-expand" aria-expanded="false" aria-label="{{$item->title}}">
                                <i class="ri-arrow-down-s-line"></i>
                            </button>
                            <div class="apl-panel">
                                <div class="{{gfx()['container']}} apl-panel-grid">
                                    <div class="apl-col">
                                        <h4>{{$item->dest->name}}</h4>
                                        <ul>
                                            @if($item->dest->children()->count() == 0)
                                                @foreach($item->dest->published(5,'view') as $itm)
                                                    <li>
                                                        <a href="{{$itm->webUrl()}}">
                                                            {{\Illuminate\Support\Str::limit($itm->title,32)}}
                                                        </a>
                                                    </li>
                                                @endforeach
                                            @else
                                                @foreach($item->dest->children()->where('hide',false)->get() as $itm)
                                                    <li>
                                                        <a href="{{$itm->webUrl()}}">
                                                            {{$itm->name}}
                                                        </a>
                                                    </li>
                                                @endforeach
                                            @endif
                                        </ul>
                                    </div>
                                    <div class="apl-col apl-latest">
                                        <h4>{{__("Latest ")}} {{$item->dest->name}}</h4>
                                        <ul>
                                            @foreach($item->dest->published(5) as $itm)
                                                <li>
                                                    <a href="{{$itm->webUrl()}}">
                                                        {{\Illuminate\Support\Str::limit($itm->title,32)}}
                                                    </a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                    <div class="apl-col apl-intro">
                                        @if(!empty($item->dest->subtitle))
                                            <h4>{{$item->dest->subtitle}}</h4>
                                        @endif
                                        @if(!empty($item->dest->description))
                                            <p>{{\Illuminate\Support\Str::limit(strip_tags($item->dest->description),180)}}</p>
                                        @endif
                                        <a class="apl-more" href="{{$item->webUrl()}}">
                                            {{__("Find more")}}
                                            <i class="ri-arrow-right-line"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </li>
                @endforeach
            </ul>

            {{-- Search, cart, account and the mobile toggle --}}
            <div class="apl-actions">
                <button type="button" class="apl-icon" data-bs-toggle="modal" data-bs-target="#apl-search" aria-label="{{__('Search')}}">
                    <i class="ri-search-line"></i>
                </button>
                <a class="apl-icon" href="{{route('client.card')}}" aria-label="{{__('Cart')}}">
                    <i class="ri-shopping-bag-3-line"></i>
                    <span class="apl-badge card-count">@if(cardCount() > 0){{cardCount()}}@endif</span>
                </a>
                <a class="apl-icon" href="{{auth('customer')->check() ? route('client.profile') : route('client.sign-in')}}" aria-label="{{__('Profile')}}">
                    <i class="ri-user-3-line"></i>
                </a>
                <button type="button" class="apl-icon apl-toggle" id="toggler-menu" aria-controls="apl-links" aria-expanded="false" aria-label="{{__('Menu')}}">
                    <i class="ri-menu-line"></i>
                </button>
            </div>
        </div>
    </div>
</nav>

{{-- Search modal --}}
<div class="modal fade" id="apl-search" tabindex="-1" aria-labelledby="apl-search-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{route('client.search')}}" class="apl-search-form" role="search">
                <label class="visually-hidden" id="apl-search-title" for="apl-search-q">{{__("Search")}}</label>
                <i class="ri-search-line"></i>
                <input type="search" name="q" id="apl-search-q" placeholder="{{__('Search')}}..." autocomplete="off">
                <button type="button" class="apl-search-close" data-bs-dismiss="modal" aria-label="{{__('Close')}}">
                    <i class="ri-close-line"></i>
                </button>
            </form>
        </div>
    </div>
</div>
