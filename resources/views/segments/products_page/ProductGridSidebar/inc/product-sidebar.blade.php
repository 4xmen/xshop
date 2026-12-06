<aside class="pgs-sidebar">
    {{-- Search --}}
    <form action="{{route('client.search')}}" class="pgs-search" role="search">
        <i class="ri-search-2-line" aria-hidden="true"></i>
        <input type="search" name="q" placeholder="{{__('Search')}}..." aria-label="{{__('Search')}}">
        <button type="submit" aria-label="{{__('Search')}}">
            <i class="ri-arrow-right-line"></i>
        </button>
    </form>

    {{-- Category tree --}}
    <details class="pgs-box" open>
        <summary>
            <span>{{__("Categories")}}</span>
            <i class="ri-arrow-down-s-line" aria-hidden="true"></i>
        </summary>
        <nav class="pgs-tree" aria-label="{{__("Categories")}}">
            <ul>
                @cache('product_sidebar_tree'. cacheNumber(), 90)
                {!! showCatNested(\App\Models\Category::where('hide',0) ->get(['id','name','parent_id','slug'])) !!}
                @endcache
            </ul>
        </nav>
    </details>

    {{-- Meta filter --}}
    <details class="pgs-box" open>
        <summary>
            <span>{{__("Filter")}}</span>
            <i class="ri-arrow-down-s-line" aria-hidden="true"></i>
        </summary>
        <div class="pgs-filter">
            <meta-filter
                props-api-link="{{route('v1.category.prop','')}}/"
                @if(isset($category))
                    category="{{$category->id}}"
                @endif
                :translate='{{vueTranslate([
                    'only' => __('Only available'),
                    'all' => __('All'),
                    "sort-by" => __('Sort by'),
                    "newset" => __('Newest'),
                    "oldest" => __('Oldest'),
                    'more-expensive' => __('More expensive'),
                    'cheaper' => __('Cheaper'),
                    'favorite' => __('Favorite'),
                    'more-sale' => __('More sale'),
                    'apply-filter' => __('Apply filter'),
                ])}}'
            >
            </meta-filter>
        </div>
    </details>
</aside>
