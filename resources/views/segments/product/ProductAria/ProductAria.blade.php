<section id="ProductAria" class="content live-setting" data-live="{{$data->area_name.'_'.$data->part}}">
    @php($hTag = findArea($data->area_name, $product)?->use_default ? 'h2' : 'h1')
    @php($off = $product->hasDiscount() ? $product->activeDiscounts()->first() : null)
    <div class="{{gfx()['container']}}">
        {{-- Breadcrumb --}}
        <nav aria-label="breadcrumb">
            <ol class="ar-crumbs">
                <li><a href="{{homeUrl()}}">{{config('app.name')}}</a></li>
                <li><a href="{{$product->category->webUrl()}}">{{$product->category->name}}</a></li>
                <li aria-current="page"><span>{{$product->name}}</span></li>
            </ol>
        </nav>

        <div class="ar-top">
            {{-- Gallery --}}
            <div class="ar-gallery">
                <div id="preview" class="ar-stage">
                    <a href="{{$product->originalImageUrl()}}" id="aria-main-img" aria-label="{{__("Gallery")}}">
                        <img src="{{$product->originalImageUrl()}}" alt="{{$product->name}}">
                    </a>
                    <span class="ar-zoom" aria-hidden="true"><i class="ri-zoom-in-line"></i></span>
                    @if($off && $off->type == 'PERCENT')
                        <span class="ar-off">-{{(float)$off->amount}}%</span>
                    @endif
                </div>
                @if($product->getMedia()->count() > 1)
                    <div class="ar-thumbs" id="aria-img-slider">
                        @foreach($product->getMedia() as $k => $media)
                            <button type="button" class="ar-thumb @if($k == 0) is-active @endif"
                                    data-href="{{$media->getUrl()}}" aria-label="{{__("Image")}} {{$k + 1}}">
                                <img src="{{$media->getUrl('product-image')}}" alt="" loading="lazy">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Buy box --}}
            <div class="ar-buy" id="aria-product-detail">
                <div class="ar-head">
                    <{{$hTag}} class="ar-title">{{$product->name}}</{{$hTag}}>
                    <div class="ar-tools">
                        <button type="button" class="ar-tool fav-btn" data-slug="{{$product->slug}}"
                                data-is-fav="{{$product->isFav()}}" title="{{__("Add to / Remove from favorites")}}">
                            <i class="ri-heart-line" aria-hidden="true"></i>
                            <i class="ri-heart-fill" aria-hidden="true"></i>
                        </button>
                        <button type="button" class="ar-tool compare-btn" data-slug="{{$product->slug}}"
                                title="{{__("Add to/ Remove from compare list")}}">
                            <i class="ri-scales-3-line" aria-hidden="true"></i>
                        </button>
                        <a href="#share-modal" class="ar-tool share-btn" title="{{__("Share")}}">
                            <i class="ri-share-line" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>

                <div class="ar-price">
                    <span id="price">{{$product->getPrice()}}</span>
                    @if($product->hasDiscount())
                        <del id="price-old">{{$product->oldPrice()}}</del>
                    @endif
                </div>

                @if($product->rating_count)
                    <div class="ar-rating">
                        <span class="ar-stars" aria-hidden="true">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="{{$product->average_rating >= $i ? 'ri-star-fill' : ($product->average_rating >= $i - .5 ? 'ri-star-half-line' : 'ri-star-line')}}"></i>
                            @endfor
                        </span>
                        {{number_format($product->average_rating, 1)}} ({{number_format($product->rating_count)}})
                    </div>
                @endif

                @if($product->excerpt)
                    <p class="ar-excerpt">{{$product->excerpt}}</p>
                @endif

                {{-- Cart --}}
                <div class="ar-cart">
                    @if($product->stock_status == 'IN_STOCK')
                        @if($product->quantities()->count() > 0)
                            <quantities-add-to-card
                                :qz='@json($product->quantities)'
                                :props='@json(usableProp($product->category->props))'
                                currency="{{config('app.currency.symbol')}}"
                                card-link="{{route('client.product-card-toggle', $product->slug)}}"
                                :translate='@json(['add-to-card' => __('Add to card')])'
                                @if($product->hasDiscount())
                                    :discount='@json($product->activeDiscounts()->first())'
                                @endif
                            ></quantities-add-to-card>
                        @else
                            <a href="{{route('client.product-card-toggle', $product->slug)}}" class="ar-cta add-to-card">
                                <i class="ri-shopping-bag-3-line" aria-hidden="true"></i>
                                {{__("Add to card")}}
                            </a>
                        @endif
                    @else
                        <span class="ar-cta is-disabled" aria-disabled="true">
                            <i class="ri-shopping-bag-3-line" aria-hidden="true"></i>
                            {{__("Not available")}}
                        </span>
                    @endif
                </div>

                {{-- Facts --}}
                <dl class="ar-facts">
                    @if($product->sku != null && $product->sku != '')
                        <dt>{{__("SKU")}}</dt>
                        <dd>{{$product->sku}}</dd>
                    @endif
                    <dt>{{__("Categories")}}</dt>
                    <dd>
                        <a href="{{$product->category->webUrl()}}" class="ar-chip">{{$product->category->name}}</a>
                        @foreach($product->categories()->where('id', '<>', $product->category->id)->get() as $cat)
                            <a href="{{$cat->webUrl()}}" class="ar-chip">{{$cat->name}}</a>
                        @endforeach
                    </dd>
                    @if($product->tags()->count() > 0)
                        <dt>{{__("Tags")}}</dt>
                        <dd>
                            @foreach($product->tags as $tag)
                                <a href="{{tagUrl($tag->slug)}}" class="ar-chip">
                                    <i class="ri-hashtag" aria-hidden="true"></i>{{$tag->name}}
                                </a>
                            @endforeach
                        </dd>
                    @endif
                </dl>
            </div>
        </div>

        {{-- Details --}}
        <div class="ar-acc" id="product-detail">
            <details name="aria-detail" open>
                <summary>{{__("Description")}} <i class="ri-arrow-down-s-line" aria-hidden="true"></i></summary>
                <div class="ar-acc-body ar-prose">
                    {!! fixShortCode($product->description) !!}
                </div>
            </details>
            @if(trim((string)$product->table) != '')
                <details name="aria-detail">
                    <summary>{{__("Product table")}} <i class="ri-arrow-down-s-line" aria-hidden="true"></i></summary>
                    <div class="ar-acc-body ar-prose">
                        {!! $product->table !!}
                    </div>
                </details>
            @endif
            @if(count($product->fullMeta()) > 0)
                <details name="aria-detail">
                    <summary>{{__("Information")}} <i class="ri-arrow-down-s-line" aria-hidden="true"></i></summary>
                    <div class="ar-acc-body">
                        <table class="ar-specs">
                            @foreach($product->fullMeta() as $meta)
                                <tr>
                                    <th scope="row"><i class="{{$meta['data']->icon}}" aria-hidden="true"></i>{{$meta['data']->label}}</th>
                                    <td>{!! $meta['human_value'] !!}</td>
                                </tr>
                            @endforeach
                        </table>
                    </div>
                </details>
            @endif
        </div>

        {{-- Related products --}}
        @php($related = \App\Models\Product::whereIn('id', $product->relatedProduct())->get())
        @if($related->count() > 0)
            <section class="ar-related" aria-labelledby="aria-related-title">
                <div class="ar-related-head">
                    <h2 id="aria-related-title">{{__("Related products")}}</h2>
                    <div class="ar-nav">
                        <button type="button" data-dir="-1" aria-label="{{__("Previous")}}"><i class="ri-arrow-left-s-line" aria-hidden="true"></i></button>
                        <button type="button" data-dir="1" aria-label="{{__("Next")}}"><i class="ri-arrow-right-s-line" aria-hidden="true"></i></button>
                    </div>
                </div>
                <div class="ar-rail" id="rel-products">
                    @foreach($related as $p)
                        <div class="item">
                            @include(\App\Models\Area::where('name', 'product-grid')->first()->defPart(), ['product' => $p])
                        </div>
                    @endforeach
                </div>
            </section>
        @endif
    </div>

    {{-- Lightbox source --}}
    <div id="hidden-images">
        @foreach($product->getMedia() as $k => $media)
            <a href="{{$media->getUrl()}}" class="ar-lb" data-gallery="aria-products">
                <img src="{{$media->getUrl('product-image')}}" id="hidden-img-{{$k}}" alt="{{$product->name}}">
            </a>
        @endforeach
    </div>
</section>
