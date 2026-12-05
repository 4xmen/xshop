<article class="MinooProductGrid xshop-product-item">

    {{-- Image, hover image and quick actions --}}
    <div class="mpg-media">
        <img src="{{$product->thumbUrl()}}" alt="{{$product->name}}" loading="lazy">
        @if($product->getMedia()->count() > 1)
            <img src="{{$product->thumbUrl2()}}" class="img-2" alt="" loading="lazy">
        @endif
        <div class="mpg-actions">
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
        <div class="mpg-cart">
            @if($product->stock_status == 'IN_STOCK')
                <a href="{{ route('client.product-card-toggle',$product->slug) }}" class="add-to-card">
                    <i class="ri-shopping-bag-3-line"></i>
                    {{__("Add to card")}}
                </a>
            @else
                <span class="is-disabled" aria-disabled="true">
                    {{__("Not available")}}
                </span>
            @endif
        </div>
    </div>

    {{-- Name and price --}}
    <div class="mpg-body">
        <h3 class="mpg-title">
            <a href="{{$product->webUrl()}}">{{$product->name}}</a>
        </h3>
        <div class="prices">
            <span class="price">{{$product->getPrice()}}</span>
            @if($product->hasDiscount())
                <span class="old-price">{{$product->oldPrice()}}</span>
            @endif
        </div>
    </div>
</article>
