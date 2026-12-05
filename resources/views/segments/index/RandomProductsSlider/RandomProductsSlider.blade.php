<section class="RandomProductsSlider live-setting" data-live="{{$data->area_name.'_'.$data->part}}">
    <div class="{{gfx()['container']}}">

        {{-- Heading and arrows --}}
        <div class="rps-head">
            <h2 class="rps-title">{{getSetting($data->area_name.'_'.$data->part.'_title')}}</h2>
            <div class="rps-arrows">
                <button type="button" class="rps-prev" aria-label="{{__("Previous")}}">
                    <i class="ri-arrow-left-s-line"></i>
                </button>
                <button type="button" class="rps-next" aria-label="{{__("Next")}}">
                    <i class="ri-arrow-right-s-line"></i>
                </button>
            </div>
        </div>

        {{-- Scrollable row of random products --}}
        <div class="rps-rail">
            @foreach(\App\Models\Product::where('status',1)->inRandomOrder()->limit((int)getSetting($data->area_name.'_'.$data->part.'_limit') ?: 10)->get() as $product)
                <article class="rps-item">
                    <div class="rps-media">
                        <img src="{{$product->imgUrl()}}" alt="{{$product->name}}" loading="lazy">
                    </div>
                    <h3 class="rps-name">
                        <a href="{{$product->webUrl()}}">{{$product->name}}</a>
                    </h3>
                    <span class="rps-price">{{$product->getPrice()}}</span>
                </article>
            @endforeach
        </div>
    </div>
</section>
