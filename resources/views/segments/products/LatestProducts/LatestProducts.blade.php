<section class='LatestProducts live-setting' data-live="{{$data->area_name.'_'.$data->part}}">
    <div class="{{gfx()['container']}}">

        {{-- Heading and link to all products --}}
        <div class="lp-head">
            <h2 class="lp-title">{{__("Latest products")}}</h2>
            <a href="{{productsUrl()}}" class="lp-more">
                {{__("All products")}}
                <i class="ri-arrow-right-line"></i>
            </a>
        </div>

        {{-- Product cards --}}
        <div class="lp-grid">
            @foreach(\App\Models\Product::where('status',1)->orderByDesc('id')->limit(4)->get() as $product)
                @include(\App\Models\Area::where('name','product-grid')->first()->defPart(),compact('product'))
            @endforeach
        </div>
    </div>
</section>
