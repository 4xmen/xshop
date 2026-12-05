<article class="DefaultProductGrid xshop-product-item">

    {{-- Image and quick actions --}}
    <div class="dpg-media">
        <img src="{{$product->thumbUrl()}}" alt="{{$product->name}}" loading="lazy">
        <div class="dpg-actions">
            <button type="button" class="fav-btn" data-slug="{{$product->slug}}" data-is-fav="{{$product->isFav()}}"
                    data-bs-custom-class="custom-tooltip" data-bs-toggle="tooltip" data-bs-placement="auto"
                    title="{{__("Add to / Remove from favorites")}}"
                    aria-label="{{__("Add to / Remove from favorites")}}">
                <i class="ri-heart-line"></i>
                <i class="ri-heart-fill"></i>
            </button>
            <button type="button" class="compare-btn" data-slug="{{$product->slug}}"
                    data-bs-custom-class="custom-tooltip" data-bs-toggle="tooltip" data-bs-placement="auto"
                    title="{{__("Add to/ Remove from compare list")}}"
                    aria-label="{{__("Add to/ Remove from compare list")}}">
                <i class="ri-scales-3-line"></i>
            </button>
        </div>
    </div>

    {{-- Name, price and cart --}}
    <div class="dpg-body">
        <h3 class="dpg-title">
            <a href="{{$product->webUrl()}}">{{$product->name}}</a>
        </h3>
        <div class="dpg-foot">
            <div class="prices">
                @if($product->hasDiscount())
                    <span class="old-price">{{$product->oldPrice()}}</span>
                @endif
                <span class="price">{{$product->getPrice()}}</span>
            </div>
            @if($product->stock_status == 'IN_STOCK')
                <a href="{{ route('client.product-card-toggle',$product->slug) }}" class="add-to-card dpg-cart"
                   title="{{__("Add to card")}}" aria-label="{{__("Add to card")}}">
                    <i class="ri-shopping-bag-3-line"></i>
                </a>
            @else
                <span class="dpg-cart is-disabled" title="{{__("Not available")}}" aria-disabled="true">
                    <i class="ri-shopping-bag-3-line"></i>
                </span>
            @endif
        </div>
    </div>
</article>
