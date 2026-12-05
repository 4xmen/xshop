<section class='MaryamCategoryProducts live-setting' data-live="{{$data->area_name.'_'.$data->part}}">
    <div class="{{gfx()['container']}}">
        <h2 class="mry-title">
            <span>{{getSetting($data->area_name.'_'.$data->part.'_title')}}</span>
        </h2>

        {{-- Product tiles from the chosen category --}}
        <ul class="mry-grid">
            @foreach(getCategoryProductBySetting($part->area_name . '_' . $part->part.'_category',12) as $product)
                <li class="mry-item">
                    <div class="mry-media">
                        <img src="{{$product->imgUrl()}}" alt="{{$product->name}}" loading="lazy">
                    </div>
                    <h3 class="mry-name">
                        <a href="{{$product->webUrl()}}">{{$product->name}}</a>
                    </h3>
                    <span class="mry-price">{{$product->getPrice()}}</span>
                </li>
            @endforeach
        </ul>
    </div>
</section>
