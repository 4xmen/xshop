<section class='ProductsSlider live-setting' data-live='{{$data->area_name.'_'.$data->part}}'>
    <div class="{{gfx()['container']}}">

        {{-- Heading and arrows --}}
        <div class="ps-head">
            <h2 class="ps-title">{{getSetting($data->area_name . '_' . $data->part.'_title')}}</h2>
            <div class="ps-arrows">
                <button type="button" class="ps-prev" aria-label="{{__("Previous")}}">
                    <i class="ri-arrow-left-s-line"></i>
                </button>
                <button type="button" class="ps-next" aria-label="{{__("Next")}}">
                    <i class="ri-arrow-right-s-line"></i>
                </button>
            </div>
        </div>

        {{-- Scrollable row of product cards --}}
        <div class="ps-rail">
            @foreach(getProductsQueryBySetting($data->area_name . '_' . $data->part.'_query') as $product)
                <div class="ps-item">
                    @include(\App\Models\Area::where('name','product-grid')->first()->defPart(),compact('product'))
                </div>
            @endforeach
        </div>
    </div>
</section>
