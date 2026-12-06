<article class="ShivaProductGrid xshop-product-item">

    {{-- Image, price chip and quick actions --}}
    <div class="spg-media">
        <img src="{{$product->thumbUrl()}}" alt="{{$product->name}}" loading="lazy">
        <div class="prices">
            @if($product->hasDiscount())
                <span class="old-price">{{$product->oldPrice()}}</span>
            @endif
            <span class="price">{{$product->getPrice()}}</span>
        </div>
        <div class="spg-actions">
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

    {{-- Name and cart --}}
    <div class="spg-body">
        <h3 class="spg-title">
            <a href="{{$product->webUrl()}}">{{$product->name}}</a>
        </h3>
        @if($product->stock_status == 'IN_STOCK')
            <a href="{{ route('client.product-card-toggle',$product->slug) }}" class="add-to-card spg-cart">
                <i class="ri-shopping-bag-3-line"></i>
                {{__("Add to card")}}
            </a>
        @else
            <span class="spg-cart is-disabled" aria-disabled="true">
                {{__("Not available")}}
            </span>
        @endif
    </div>
</article>
