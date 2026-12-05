<section class="ProductFaraz content live-setting" data-live="{{$data->area_name.'_'.$data->part}}">
    @php($hTag = findArea($data->area_name, $product)?->use_default ? 'h2' : 'h1')
    @php($hasTable = trim((string)$product->table) != '')
    <div class="{{gfx()['container']}}">
        {{-- Breadcrumb --}}
        <nav aria-label="breadcrumb">
            <ol class="fz-crumbs">
                <li><a href="{{homeUrl()}}">{{config('app.name')}}</a></li>
                <li><a href="{{$product->category->webUrl()}}">{{$product->category->name}}</a></li>
                <li aria-current="page"><span>{{$product->name}}</span></li>
            </ol>
        </nav>

        <div class="fz-layout">
            {{-- Head --}}
            <div class="fz-panel fz-top">
                <div id="preview" class="fz-stage">
                    <a href="{{$product->originalImageUrl()}}" aria-label="{{__("Gallery")}}">
                        <img src="{{$product->originalImageUrl()}}" alt="{{$product->name}}">
                    </a>
                    <span class="fz-zoom" aria-hidden="true"><i class="ri-zoom-in-line"></i></span>
                </div>
                <div class="fz-intro">
                    <div class="fz-head">
                        <{{$hTag}} class="fz-title">{{$product->name}}</{{$hTag}}>
                        <div class="fz-tools">
                            <button type="button" class="fz-tool fav-btn" data-slug="{{$product->slug}}"
                                    data-is-fav="{{$product->isFav()}}" title="{{__("Add to / Remove from favorites")}}">
                                <i class="ri-heart-line" aria-hidden="true"></i>
                                <i class="ri-heart-fill" aria-hidden="true"></i>
                            </button>
                            <a href="#share-modal" class="fz-tool share-btn" title="{{__("Share")}}">
                                <i class="ri-share-line" aria-hidden="true"></i>
                            </a>
                            <button type="button" class="fz-tool compare-btn" data-slug="{{$product->slug}}"
                                    title="{{__("Add to compare list")}}">
                                <i class="ri-scales-3-line" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>
                    <dl class="fz-facts">
                        @if($product->sku != null && $product->sku != '')
                            <dt>{{__("SKU")}}</dt>
                            <dd>{{$product->sku}}</dd>
                        @endif
                        <dt>{{__("Categories")}}</dt>
                        <dd>
                            <a href="{{$product->category->webUrl()}}" class="fz-chip">{{$product->category->name}}</a>
                            @foreach($product->categories()->where('id', '<>', $product->category->id)->get() as $cat)
                                <a href="{{$cat->webUrl()}}" class="fz-chip">{{$cat->name}}</a>
                            @endforeach
                        </dd>
                        <dt>{{__("View")}}</dt>
                        <dd>{{number_format($product->view)}}</dd>
                    </dl>
                </div>
            </div>

            {{-- Buy card --}}
            <aside class="fz-aside">
                <div class="fz-panel fz-buy">
                    <a href="#faraz-comment" class="fz-badge">
                        <i class="ri-star-fill" aria-hidden="true"></i>
                        @if($product->rating_count)
                            {{number_format($product->average_rating, 1)}} ({{number_format($product->rating_count)}})
                        @else
                            {{__("Without any rate")}}
                        @endif
                    </a>
                    <div class="fz-price">
                        <span id="price">{{$product->getPrice()}}</span>
                        @if($product->hasDiscount())
                            <del id="price-old">{{$product->oldPrice()}}</del>
                        @endif
                    </div>
                    <div class="fz-cart">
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
                                <a href="{{route('client.product-card-toggle', $product->slug)}}" class="fz-cta add-to-card">
                                    <i class="ri-shopping-bag-3-line" aria-hidden="true"></i>
                                    {{__("Add to card")}}
                                </a>
                            @endif
                        @else
                            <span class="fz-cta is-disabled" aria-disabled="true">
                                <i class="ri-shopping-bag-3-line" aria-hidden="true"></i>
                                {{__("Not available")}}
                            </span>
                        @endif
                    </div>
                    @if(getSetting($data->area_name.'_'.$data->part.'_text'))
                        <div class="fz-note">
                            {!! getSetting($data->area_name.'_'.$data->part.'_text') !!}
                        </div>
                    @endif
                </div>
                <nav class="fz-panel fz-jump" aria-label="{{$product->name}}">
                    <a href="#faraz-detail">
                        <i class="ri-information-2-line" aria-hidden="true"></i>
                        {{__("Detail")}}
                        <i class="ri-arrow-down-line" aria-hidden="true"></i>
                    </a>
                    @if($hasTable)
                        <a href="#faraz-table">
                            <i class="ri-table-2" aria-hidden="true"></i>
                            {{__("Table")}}
                            <i class="ri-arrow-down-line" aria-hidden="true"></i>
                        </a>
                    @endif
                    <a href="#faraz-comment">
                        <i class="ri-chat-3-line" aria-hidden="true"></i>
                        {{__("Comments & Rate")}}
                        <i class="ri-arrow-down-line" aria-hidden="true"></i>
                    </a>
                </nav>
            </aside>

            <div class="fz-body">
                {{-- About --}}
                <div class="fz-panel">
                    <h2 class="fz-h">{{__("About")}} {{$product->name}}</h2>
                    @if($product->excerpt)
                        <p class="fz-text">{{$product->excerpt}}</p>
                    @endif
                    <button type="button" class="fz-more-btn" aria-expanded="false" aria-controls="faraz-more">
                        {{__("Read more")}} <i class="ri-arrow-down-s-line" aria-hidden="true"></i>
                    </button>
                    <div class="fz-more fz-prose" id="faraz-more" hidden>
                        {!! fixShortCode($product->description) !!}
                    </div>
                </div>

                {{-- Detail --}}
                <div class="fz-panel" id="faraz-detail">
                    <h2 class="fz-h">{{__("Detail")}}</h2>
                    <table class="fz-specs">
                        @foreach($product->fullMeta() as $meta)
                            <tr>
                                <th scope="row"><i class="{{$meta['data']->icon}}" aria-hidden="true"></i>{{$meta['data']->label}}</th>
                                <td>{!! $meta['human_value'] !!}</td>
                            </tr>
                        @endforeach
                    </table>
                </div>

                {{-- Table --}}
                @if($hasTable)
                    <div class="fz-panel" id="faraz-table">
                        <h2 class="fz-h">{{__("Table")}}</h2>
                        <div class="fz-prose">
                            {!! $product->table !!}
                        </div>
                    </div>
                @endif

                {{-- Comments and rate --}}
                <div class="fz-panel" id="faraz-comment">
                    <h2 class="fz-h">{{__("Comments & Rate")}}</h2>
                    @if($product->evaluations()->count() > 0)
                        <form id="rating-form" class="fz-rate" method="post" data-url="{{route('client.rate')}}">
                            @csrf
                            <input type="hidden" name="rateable_id" value="{{$product->id}}">
                            <input type="hidden" name="rateable_type" value="{{\App\Models\Product::class}}">
                            @foreach($product->evaluations() as $e)
                                <rate-input xtitle="{{$e->title}}" xname="rate[{{$e->id}}]"
                                            :xvalue="{{detectRateCustomer(\App\Models\Product::class, $product->id, $e->id)}}"></rate-input>
                                <hr>
                            @endforeach
                            <button class="fz-submit">
                                <i class="ri-send-plane-line" aria-hidden="true"></i>
                                {{__("Send")}}
                            </button>
                        </form>
                    @endif

                    @if(count($data->comments ?? []) > 0)
                        <div class="fz-comments">
                            @foreach($data->comments as $comment)
                                @include('segments.post.SimplePost.inc.comment-detail', $comment)
                            @endforeach
                        </div>
                    @endif

                    <h2 class="fz-h">{{__("Post your comment")}}</h2>
                    @include('components.err')
                    <form id="comment-form" class="safe-form fz-form" method="post">
                        <div class="safe-url" data-url="{{route('client.comment.submit')}}"></div>
                        @csrf
                        <input type="hidden" name="commentable_type" value="{{$data->commentable_type}}">
                        <input type="hidden" name="commentable_id" value="{{$data->commentable_id}}">
                        <input type="hidden" name="parent_id" id="parent_id">
                        @if(auth()->check() || auth('customer')->check())
                            <div class="fz-full fz-as">
                                {{auth()->check() ? auth()->user()->name : auth('customer')->user()->name}}
                            </div>
                        @else
                            <div class="fz-field">
                                <label for="faraz-name">{{__("Name")}}</label>
                                <input type="text" name="name" id="faraz-name" placeholder="{{__("Name")}}" autocomplete="name">
                            </div>
                            <div class="fz-field">
                                <label for="faraz-email">{{__("Email")}}</label>
                                <input type="email" name="email" id="faraz-email" placeholder="{{__("Email")}}" autocomplete="email">
                            </div>
                        @endif
                        <div class="fz-field fz-full">
                            <label for="faraz-message">{{__("Message")}}</label>
                            <textarea name="message" id="faraz-message" placeholder="{{__("Message...")}}" rows="4"></textarea>
                        </div>
                        <button class="fz-submit">
                            <i class="ri-send-plane-2-line" aria-hidden="true"></i>
                            {{__("Send")}}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Lightbox source --}}
    <div id="hidden-images">
        @foreach($product->getMedia() as $k => $media)
            <a href="{{$media->getUrl()}}" class="fz-lb" data-gallery="faraz-products">
                <img src="{{$media->getUrl('product-image')}}" id="hidden-img-{{$k}}" alt="{{$product->name}}">
            </a>
        @endforeach
    </div>
</section>
