@cache('page_single_sidebar1'.app()->getLocale(). cacheNumber(), 90)
<aside class="ps">
    {{-- Search --}}
    <form action="{{route('client.search')}}" class="ps-search" role="search">
        <i class="ri-search-2-line" aria-hidden="true"></i>
        <input type="search" name="q" placeholder="{{__('Search')}}..." aria-label="{{__('Search')}}">
        <button type="submit" aria-label="{{__('Search')}}">
            <i class="ri-arrow-right-line"></i>
        </button>
    </form>

    {{-- Recent posts --}}
    <section class="ps-box">
        <h2 class="ps-heading">{{__("Recent posts")}}</h2>
        <ul class="ps-recent">
            @foreach(\App\Models\Post::where('status',1)->orderByDesc('id')->limit(5)->get() as $pst)
                <li>
                    <a href="{{$pst->webUrl()}}">
                        <img src="{{$pst->imgUrl()}}" alt="" loading="lazy">
                        <span>
                            <strong>{{$pst->title}}</strong>
                            <small>{{$pst->created_at->ldate('Y/m/d')}}</small>
                        </span>
                    </a>
                </li>
            @endforeach
        </ul>
    </section>

    {{-- Groups --}}
    <section class="ps-box">
        <h2 class="ps-heading">{{__("Groups")}}</h2>
        <nav class="ps-groups" aria-label="{{__("Groups")}}">
            <ul>
                @foreach(\App\Models\Group::whereNull('parent_id')->get() as $grp)
                    <li>
                        <a href="{{$grp->webUrl()}}">
                            {{$grp->name}}
                            <i class="ri-arrow-right-s-line" aria-hidden="true"></i>
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>
    </section>
</aside>
@endcache
