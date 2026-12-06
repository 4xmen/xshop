<section class="ProductGrid content live-setting" data-live="{{$data->area_name.'_'.$data->part}}" id="product-list-view">
    <div class="{{gfx()['container']}}">
        <header class="pgd-head">
            <h1 class="pgd-title">{{$title}}</h1>
            <span class="pgd-count">{{number_format($products->total())}} {{__("Products")}}</span>
        </header>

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
