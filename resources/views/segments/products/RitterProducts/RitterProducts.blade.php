<section class="RitterProducts live-setting" data-live="{{$data->area_name.'_'.$data->part}}">
    <div class="{{gfx()['container']}}">
        <div class="rp-grid">
            @foreach(\App\Models\Product::with('category','creators')->where('status',1)->orderByDesc('id')->limit(4)->get() as $product)
                <article class="rp-card">

                    {{-- Image and quick actions --}}
                    <div class="rp-media">
                        <img src="{{$product->imgUrl()}}" alt="{{$product->name}}" loading="lazy">
                        <div class="rp-actions">
                            <button type="button" class="fav-btn" data-slug="{{$product->slug}}"
                                    data-is-fav="{{$product->isFav()}}"
                                    data-bs-custom-class="custom-tooltip" data-bs-toggle="tooltip"
                                    data-bs-placement="top"
                                    title="{{__("Add to / Remove from favorites")}}"
                                    aria-label="{{__("Add to / Remove from favorites")}}">
                                <i class="ri-heart-line"></i>
                                <i class="ri-heart-fill"></i>
                            </button>
                            <button type="button" class="compare-btn" data-slug="{{$product->slug}}"
                                    data-bs-custom-class="custom-tooltip" data-bs-toggle="tooltip"
                                    data-bs-placement="top"
                                    title="{{__("Add to/ Remove from compare list")}}"
                                    aria-label="{{__("Add to/ Remove from compare list")}}">
                                <i class="ri-scales-3-line"></i>
                            </button>
                        </div>
                    </div>

                    {{-- Category, name, creators, price and cart --}}
                    <div class="rp-body">
                        @if($product->category)
                            <a class="rp-category" href="{{$product->category->webUrl()}}">
                                {{$product->category->name}}
                            </a>
                        @endif
                        <h3 class="rp-title">
                            <a href="{{$product->webUrl()}}">{{$product->name}}</a>
                        </h3>
                        @if($product->creators->count() > 0)
                            <p class="rp-creators">{{$product->creators->pluck('name')->implode(' · ')}}</p>
                        @endif
                        <div class="rp-foot">
                            <span class="rp-price">{{$product->getPrice()}}</span>
                            @if($product->stock_status == 'IN_STOCK')
                                <a href="{{ route('client.product-card-toggle',$product->slug) }}"
                                   class="add-to-card rp-cart">
                                    <i class="ri-add-line"></i>
                                    {{__("Add to card")}}
                                </a>
                            @else
                                <span class="rp-cart is-disabled" aria-disabled="true">
                                    {{__("Not available")}}
                                </span>
                            @endif
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
