<x-ui.heading :title="$title ?? null" :level="1" @class(['pg-head', 'x-head--center' => $layout !== 'offcanvas'])>
    @if($layout === 'offcanvas')
        <x-slot:action>
            <button type="button" class="x-btn x-btn--secondary pg-filter-btn" id="filter-btn-show"
                    aria-controls="hidden-sidebar" aria-haspopup="dialog" aria-label="{{ __('Sort & filter') }}"
                    data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-custom-class="custom-tooltip"
                    data-bs-title="{{ __('Sort & filter') }}">
                <i class="ri-sort-desc" aria-hidden="true"></i>
                <span class="pg-filter-label">{{ __('Sort & filter') }}</span>
            </button>
        </x-slot:action>
    @endif
</x-ui.heading>
@if($layout === 'offcanvas')
    <dialog id="hidden-sidebar" class="pg-drawer" aria-label="{{ __('Sort & filter') }}">
        <div class="pg-drawer-head">
            <span class="pg-drawer-title">{{ __('Sort & filter') }}</span>
            <button type="button" class="x-btn x-btn--ghost x-btn--icon x-btn--sm pg-drawer-close"
                    aria-label="{{ __('Close') }}">
                <i class="ri-close-line" aria-hidden="true"></i>
            </button>
        </div>
        @if($drawerFilterOnly ?? false)
            <aside class="pg-sidebar">
                @include('segments.products_page.ProductGridSidebar.inc.product-filter')
            </aside>
        @else
            @include('segments.products_page.ProductGridSidebar.inc.product-sidebar')
        @endif
    </dialog>
@endif
<div class="pg-layout">
    @if($layout === 'sidebar')
        <div class="pg-side">
            @include('segments.products_page.ProductGridSidebar.inc.product-sidebar')
        </div>
    @endif
    <div class="pg-main">
        @if($products->isEmpty())
            <x-ui.empty icon="ri-shopping-bag-3-line" :message="__('No products yet')"/>
        @endif
        <div class="row" id="list-row">
            @foreach($products as $product)
                <div class="{{ getSetting('grid-class') }}">
                    @include(productGridBlade(), compact('product'))
                </div>
            @endforeach
        </div>
        @include('website.inc.website-lazy-pagination', ['items' => $products])
    </div>
</div>
