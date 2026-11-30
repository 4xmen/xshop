<aside class="pg-sidebar">
    @cache('product_sidebar'. cacheNumber(), 90)
    <div class="side-item">
        <h2 class="side-title">{{ __('Search') }}</h2>
        <form action="{{ route('client.search') }}" class="side-data" role="search">
            <div class="input-group">
                <input type="search" name="q" class="form-control" placeholder="{{ __('Search') }}..."
                       aria-label="{{ __('Search') }}">
                <button class="x-btn x-btn--outline x-btn--icon" type="submit" id="button-addon2"
                        aria-label="{{ __('Search') }}">
                    <i class="ri-search-2-line" aria-hidden="true"></i>
                </button>
            </div>
        </form>
    </div>
    <div class="side-item">
        <h2 class="side-title">{{ __('Categories') }}</h2>
        <nav class="side-data side-list" aria-label="{{ __('Categories') }}">
            <ul>
                {!! showCatNested(\App\Models\Category::where('hide', 0)->get(['id', 'name', 'parent_id', 'slug'])) !!}
            </ul>
        </nav>
    </div>
    @endcache
    @include('segments.products_page.ProductGridSidebar.inc.product-filter')
</aside>
