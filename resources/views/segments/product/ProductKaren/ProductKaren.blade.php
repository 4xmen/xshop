<section id="ProductKaren" class="content live-setting" data-live="{{$data->area_name.'_'.$data->part}}">
    @php($hTag = findArea($data->area_name, $product)?->use_default ? 'h2' : 'h1')
    @php($off = $product->hasDiscount() ? $product->activeDiscounts()->first() : null)
    @php($hasTable = trim((string)$product->table) != '')
    @php($canRate = auth('customer')->check() && $product->evaluations()->count() > 0)
    <div class="{{gfx()['container']}}">
        @include('components.err')
        <div class="kr-top">
            {{-- Gallery --}}
            <div class="kr-gallery">
                @if($product->getMedia()->count() > 1)
                    <div class="kr-thumbs" id="karen-img-slider">
                        @foreach($product->getMedia() as $k => $media)
                            <button type="button" class="kr-thumb @if($k == 0) is-active @endif"
                                    data-href="{{$media->getUrl()}}" aria-label="{{__("Image")}} {{$k + 1}}">
                                <img src="{{$media->getUrl('product-image')}}" alt="" loading="lazy">
                            </button>
                        @endforeach
                    </div>
                @endif
                <div id="preview" class="kr-stage">
                    <a href="{{$product->originalImageUrl()}}" id="karen-main-img" aria-label="{{__("Gallery")}}">
                        <img src="{{$product->originalImageUrl()}}" alt="{{$product->name}}">
                    </a>
                    <span class="kr-zoom" aria-hidden="true"><i class="ri-zoom-in-line"></i></span>
                    @if($off && $off->type == 'PERCENT')
                        <span class="kr-off">-{{(float)$off->amount}}%</span>
                    @endif
                </div>
            </div>

            {{-- Detail --}}
            <div class="kr-detail" id="karen-product-detail">
                <nav aria-label="breadcrumb">
                    <ol class="kr-crumbs">
                        <li><a href="{{homeUrl()}}">{{config('app.name')}}</a></li>
                        <li><a href="{{$product->category->webUrl()}}">{{$product->category->name}}</a></li>
                        <li aria-current="page"><span>{{$product->name}}</span></li>
                    </ol>
                </nav>
                <{{$hTag}} class="kr-title">{{$product->name}}</{{$hTag}}>
                @if($product->excerpt)
                    <p class="kr-excerpt">{{$product->excerpt}}</p>
                @endif

                <div class="kr-buy-row">
                    <div class="kr-price">
                        <span id="price">{{$product->getPrice()}}</span>
                        @if($product->hasDiscount())
                            <del id="price-old">{{$product->oldPrice()}}</del>
                        @endif
                    </div>
                    @if($product->rating_count)
                        <div class="kr-rating">
                            <span class="kr-stars" aria-hidden="true">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="{{$product->average_rating >= $i ? 'ri-star-fill' : ($product->average_rating >= $i - .5 ? 'ri-star-half-line' : 'ri-star-line')}}"></i>
                                @endfor
                            </span>
                            {{number_format($product->average_rating, 1)}} ({{number_format($product->rating_count)}})
                        </div>
                    @endif
                </div>

                {{-- Cart --}}
                <div class="kr-cart">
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
                            <a href="{{route('client.product-card-toggle', $product->slug)}}" class="kr-cta add-to-card">
                                <i class="ri-shopping-bag-3-line" aria-hidden="true"></i>
                                {{__("Add to card")}}
                            </a>
                        @endif
                    @else
                        <span class="kr-cta is-disabled" aria-disabled="true">
                            <i class="ri-shopping-bag-3-line" aria-hidden="true"></i>
                            {{__("Not available")}}
                        </span>
                    @endif
                </div>

                <div class="kr-actions">
                    <button type="button" class="kr-action fav-btn" data-slug="{{$product->slug}}"
                            data-is-fav="{{$product->isFav()}}">
                        <i class="ri-heart-line" aria-hidden="true"></i>
                        <i class="ri-heart-fill" aria-hidden="true"></i>
                        {{__("Add to / Remove from favorites")}}
                    </button>
                    <button type="button" class="kr-action compare-btn" data-slug="{{$product->slug}}">
                        <i class="ri-scales-3-line" aria-hidden="true"></i>
                        {{__("Add to compare list")}}
                    </button>
                </div>

                {{-- Facts --}}
                <dl class="kr-facts">
                    @if($product->sku != null && $product->sku != '')
                        <dt>{{__("SKU")}}</dt>
                        <dd>{{$product->sku}}</dd>
                    @endif
                    <dt>{{__("Categories")}}</dt>
                    <dd>
                        <a href="{{$product->category->webUrl()}}" class="kr-chip">{{$product->category->name}}</a>
                        @foreach($product->categories()->where('id', '<>', $product->category->id)->get() as $cat)
                            <a href="{{$cat->webUrl()}}" class="kr-chip">{{$cat->name}}</a>
                        @endforeach
                    </dd>
                    @if($product->tags()->count() > 0)
                        <dt>{{__("Tags")}}</dt>
                        <dd>
                            @foreach($product->tags as $tag)
                                <a href="{{tagUrl($tag->slug)}}" class="kr-chip">
                                    <i class="ri-hashtag" aria-hidden="true"></i>{{$tag->name}}
                                </a>
                            @endforeach
                        </dd>
                    @endif
                </dl>
            </div>
        </div>

        {{-- Tabs --}}
        <div class="kr-tabs">
            <div class="kr-tablist" role="tablist">
                <button type="button" class="kr-tab" role="tab" id="karen-tab-desc" aria-controls="karen-desc" aria-selected="true">
                    {{__("Description")}}
                </button>
                @if($hasTable)
                    <button type="button" class="kr-tab" role="tab" id="karen-tab-table" aria-controls="karen-table" aria-selected="false" tabindex="-1">
                        {{__("Product table")}}
                    </button>
                @endif
                <button type="button" class="kr-tab" role="tab" id="karen-tab-info" aria-controls="karen-info" aria-selected="false" tabindex="-1">
                    {{__("Information")}}
                </button>
                @if($canRate)
                    <button type="button" class="kr-tab" role="tab" id="karen-tab-rate" aria-controls="karen-rate" aria-selected="false" tabindex="-1">
                        {{__("Rate")}}
                    </button>
                @endif
                <span class="kr-ink" aria-hidden="true"></span>
            </div>
            <div class="kr-panel kr-prose" role="tabpanel" id="karen-desc" aria-labelledby="karen-tab-desc">
                {!! fixShortCode($product->description) !!}
            </div>
            @if($hasTable)
                <div class="kr-panel kr-prose" role="tabpanel" id="karen-table" aria-labelledby="karen-tab-table" hidden>
                    {!! $product->table !!}
                </div>
            @endif
            <div class="kr-panel" role="tabpanel" id="karen-info" aria-labelledby="karen-tab-info" hidden>
                <table class="kr-specs">
                    @foreach($product->fullMeta() as $meta)
                        <tr>
                            <th scope="row"><i class="{{$meta['data']->icon}}" aria-hidden="true"></i>{{$meta['data']->label}}</th>
                            <td>{!! $meta['human_value'] !!}</td>
                        </tr>
                    @endforeach
                </table>
            </div>
            @if($canRate)
                <div class="kr-panel" role="tabpanel" id="karen-rate" aria-labelledby="karen-tab-rate" hidden>
                    <form id="rating-form" class="kr-rate" method="post" data-url="{{route('client.rate')}}">
                        @csrf
                        <input type="hidden" name="rateable_id" value="{{$product->id}}">
                        <input type="hidden" name="rateable_type" value="{{\App\Models\Product::class}}">
                        @foreach($product->evaluations() as $e)
                            <rate-input xtitle="{{$e->title}}" xname="rate[{{$e->id}}]"
                                        :xvalue="{{detectRateCustomer(\App\Models\Product::class, $product->id, $e->id)}}"></rate-input>
                            <hr>
                        @endforeach
                        <button class="kr-submit">
                            <i class="ri-send-plane-line" aria-hidden="true"></i>
                            {{__("Send")}}
                        </button>
                    </form>
                </div>
            @endif
        </div>

        {{-- Related products --}}
        @php($related = \App\Models\Product::whereIn('id', $product->relatedProduct())->get())
        @if($related->count() > 0)
            <section class="kr-related" aria-labelledby="karen-related-title">
                <div class="kr-related-head">
                    <h2 id="karen-related-title">{{__("Related products")}}</h2>
                    <div class="kr-nav">
                        <button type="button" data-dir="-1" aria-label="{{__("Previous")}}"><i class="ri-arrow-left-s-line" aria-hidden="true"></i></button>
                        <button type="button" data-dir="1" aria-label="{{__("Next")}}"><i class="ri-arrow-right-s-line" aria-hidden="true"></i></button>
                    </div>
                </div>
                <div class="kr-rail" id="rel-products">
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
            <a href="{{$media->getUrl()}}" class="kr-lb" data-gallery="karen-products">
                <img src="{{$media->getUrl('product-image')}}" id="hidden-img-{{$k}}" alt="{{$product->name}}">
            </a>
        @endforeach
    </div>
</section>
