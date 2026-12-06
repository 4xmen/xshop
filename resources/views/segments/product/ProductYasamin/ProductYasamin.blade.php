<section id="ProductYasamin" class="content live-setting" data-live="{{$data->area_name.'_'.$data->part}}">
    @php($hTag = findArea($data->area_name, $product)?->use_default ? 'h2' : 'h1')
    @php($media = $product->getMedia())
    <div class="{{gfx()['container']}}">
        <div class="ys-top">
            {{-- Summary --}}
            <div class="ys-info">
                <nav aria-label="breadcrumb">
                    <ol class="ys-crumbs">
                        <li><a href="{{homeUrl()}}">{{config('app.name')}}</a></li>
                        <li><a href="{{$product->category->webUrl()}}">{{$product->category->name}}</a></li>
                        <li aria-current="page"><span>{{$product->name}}</span></li>
                    </ol>
                </nav>
                <div class="ys-head">
                    <{{$hTag}} class="ys-title">{{$product->name}}</{{$hTag}}>
                    <div class="ys-tools">
                        <button type="button" class="ys-tool fav-btn" data-slug="{{$product->slug}}"
                                data-is-fav="{{$product->isFav()}}" title="{{__("Add to / Remove from favorites")}}">
                            <i class="ri-heart-line" aria-hidden="true"></i>
                            <i class="ri-heart-fill" aria-hidden="true"></i>
                        </button>
                        <button type="button" class="ys-tool compare-btn" data-slug="{{$product->slug}}"
                                title="{{__("Add to/ Remove from compare list")}}">
                            <i class="ri-scales-3-line" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>

                <div class="ys-buy-row">
                    <div class="ys-price">
                        <span id="price">{{$product->getPrice()}}</span>
                        @if($product->hasDiscount())
                            <del id="price-old">{{$product->oldPrice()}}</del>
                        @endif
                    </div>
                    <div class="ys-rating">
                        <span class="ys-stars" aria-hidden="true">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="{{$product->average_rating >= $i ? 'ri-star-fill' : ($product->average_rating >= $i - .5 ? 'ri-star-half-line' : 'ri-star-line')}}"></i>
                            @endfor
                        </span>
                        @if($product->rating_count)
                            {{number_format($product->average_rating, 1)}} ({{number_format($product->rating_count)}})
                        @else
                            {{__("Without any rate")}}
                        @endif
                    </div>
                </div>

                {{-- Cart --}}
                <div class="ys-cart">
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
                            <a href="{{route('client.product-card-toggle', $product->slug)}}" class="ys-cta add-to-card">
                                <i class="ri-shopping-bag-3-line" aria-hidden="true"></i>
                                {{__("Add to card")}}
                            </a>
                        @endif
                    @else
                        <span class="ys-cta is-disabled" aria-disabled="true">
                            <i class="ri-shopping-bag-3-line" aria-hidden="true"></i>
                            {{__("Not available")}}
                        </span>
                    @endif
                </div>

                {{-- Facts --}}
                <dl class="ys-facts">
                    @if($product->sku != null && $product->sku != '')
                        <dt>{{__("SKU")}}</dt>
                        <dd>{{$product->sku}}</dd>
                    @endif
                    <dt>{{__("Categories")}}</dt>
                    <dd>
                        <a href="{{$product->category->webUrl()}}" class="ys-chip">{{$product->category->name}}</a>
                        @foreach($product->categories()->where('id', '<>', $product->category->id)->get() as $cat)
                            <a href="{{$cat->webUrl()}}" class="ys-chip">{{$cat->name}}</a>
                        @endforeach
                    </dd>
                    @if($product->tags()->count() > 0)
                        <dt>{{__("Tags")}}</dt>
                        <dd>
                            @foreach($product->tags as $tag)
                                <a href="{{tagUrl($tag->slug)}}" class="ys-chip">
                                    <i class="ri-hashtag" aria-hidden="true"></i>{{$tag->name}}
                                </a>
                            @endforeach
                        </dd>
                    @endif
                </dl>
            </div>

            {{-- Images --}}
            <div class="ys-media" id="yac-images">
                <div id="preview">
                    <a href="{{$product->originalImageUrl()}}" class="ys-shot" aria-label="{{__("Gallery")}}">
                        <img src="{{$product->originalImageUrl()}}" alt="{{$product->name}}">
                    </a>
                </div>
                @foreach($media as $k => $m)
                    @continue($k == $product->image_index)
                    <a href="{{$m->getUrl()}}" class="ys-shot" aria-label="{{__("Image")}} {{$k + 1}}">
                        <img src="{{$m->getUrl('product-image')}}" alt="{{$product->name}}" loading="lazy">
                    </a>
                @endforeach
            </div>
        </div>

        {{-- Story --}}
        <div class="ys-story">
            <div>
                <h2 class="ys-h">{{__("Description")}}</h2>
                @if($product->excerpt)
                    <p class="ys-lead">{{$product->excerpt}}</p>
                @endif
                <div class="ys-prose">
                    {!! fixShortCode($product->description) !!}
                    @if(trim((string)$product->table) != '')
                        {!! $product->table !!}
                    @endif
                </div>
            </div>
            <div class="ys-side">
                @if(count($product->fullMeta()) > 0)
                    <div class="ys-box">
                        <h2 class="ys-h">{{__("Information")}}</h2>
                        <table class="ys-specs">
                            @foreach($product->fullMeta() as $meta)
                                <tr>
                                    <th scope="row"><i class="{{$meta['data']->icon}}" aria-hidden="true"></i>{{$meta['data']->label}}</th>
                                    <td>{!! $meta['human_value'] !!}</td>
                                </tr>
                            @endforeach
                        </table>
                    </div>
                @endif
                @if(auth('customer')->check() && $product->evaluations()->count() > 0)
                    <div class="ys-box">
                        <h2 class="ys-h">{{__("Rate")}}</h2>
                        <form id="rating-form" class="ys-rate" method="post" data-url="{{route('client.rate')}}">
                            @csrf
                            <input type="hidden" name="rateable_id" value="{{$product->id}}">
                            <input type="hidden" name="rateable_type" value="{{\App\Models\Product::class}}">
                            @foreach($product->evaluations() as $e)
                                <rate-input xtitle="{{$e->title}}" xname="rate[{{$e->id}}]"
                                            :xvalue="{{detectRateCustomer(\App\Models\Product::class, $product->id, $e->id)}}"></rate-input>
                                <hr>
                            @endforeach
                            <button class="ys-submit">
                                <i class="ri-send-plane-line" aria-hidden="true"></i>
                                {{__("Send")}}
                            </button>
                        </form>
                    </div>
                @endif
            </div>
        </div>

        {{-- Related products --}}
        @php($related = \App\Models\Product::whereIn('id', $product->relatedProduct())->get())
        @if($related->count() > 0)
            <section class="ys-related" aria-labelledby="yasamin-related-title">
                <div class="ys-related-head">
                    <h2 id="yasamin-related-title">{{__("Related products")}}</h2>
                    <div class="ys-nav">
                        <button type="button" data-dir="-1" aria-label="{{__("Previous")}}"><i class="ri-arrow-left-s-line" aria-hidden="true"></i></button>
                        <button type="button" data-dir="1" aria-label="{{__("Next")}}"><i class="ri-arrow-right-s-line" aria-hidden="true"></i></button>
                    </div>
                </div>
                <div class="ys-rail" id="rel-products">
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
        @foreach($media as $k => $m)
            <a href="{{$m->getUrl()}}" class="ys-lb" data-gallery="yasamin-products">
                <img src="{{$m->getUrl('product-image')}}" id="hidden-img-{{$k}}" alt="{{$product->name}}">
            </a>
        @endforeach
    </div>
</section>
