@php($key = $data->area_name.'_'.$data->part)
<section class="ProductGridSidebar content live-setting" data-live="{{$key}}" id="product-list-view">
    <div class="{{gfx()['container']}}">
        {{-- Title row, when no default header shows it --}}
        @if(!findArea($data->area_name)?->use_default)
            <header class="pgs-head">
                <h1 class="pgs-title">{{$title}}</h1>
                <span class="pgs-count">{{number_format($products->total())}} {{__("Products")}}</span>
            </header>
        @endif

        <div class="pgs-layout @if(getSetting($key.'_invert')) is-inverted @endif">
            <div class="pgs-aside">
                @include('segments.products_page.ProductGridSidebar.inc.product-sidebar')
            </div>

            <div class="pgs-main">
                <div class="row" id="list-row">
                    @foreach($products as $product)
                        <div class="{{getSetting('grid-class')}}">
                            @include(\App\Models\Area::where('name','product-grid')->first()->defPart(),compact('product'))
                        </div>
                    @endforeach
                </div>
                @include('website.inc.website-lazy-pagination',['items' => $products])
            </div>
        </div>
    </div>
</section>
