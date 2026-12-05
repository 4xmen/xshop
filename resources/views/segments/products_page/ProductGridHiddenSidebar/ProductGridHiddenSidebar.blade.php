<section class="ProductGridHiddenSidebar live-setting" data-live="{{$data->area_name.'_'.$data->part}}">
    <div class="{{gfx()['container']}}">
        <header class="pgh-head">
            <div class="pgh-heading">
                <h1 class="pgh-title">{{$title}}</h1>
                <span class="pgh-count">{{number_format($products->total())}} {{__("Products")}}</span>
            </div>
            <button type="button" class="pgh-toggle" id="filter-btn-show"
                    aria-controls="hidden-sidebar" aria-expanded="false">
                <i class="ri-equalizer-line" aria-hidden="true"></i>
                <span>{{__("Sort & filter")}}</span>
            </button>
        </header>

        {{-- Filter drawer --}}
        <div id="hidden-sidebar" hidden>
            <div class="pgh-panel" role="dialog" aria-modal="true" aria-labelledby="pgh-drawer-title">
                <div class="pgh-panel-head">
                    <strong id="pgh-drawer-title">{{__("Sort & filter")}}</strong>
                    <button type="button" class="pgh-close" aria-label="{{__("Close")}}">
                        <i class="ri-close-line"></i>
                    </button>
                </div>
                @include('segments.products_page.ProductGridHiddenSidebar.inc.product-sidebar-filter')
            </div>
        </div>

        <div class="row" id="list-row">
            @foreach($products as $product)
                <div class="{{getSetting('grid-class')}}">
                    @include(\App\Models\Area::where('name','product-grid')->first()->defPart(),compact('product'))
                </div>
            @endforeach
        </div>
        @include('website.inc.website-lazy-pagination',['items' => $products])
    </div>
</section>
