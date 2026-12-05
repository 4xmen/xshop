@php($products = \App\Models\Product::with('category')->whereIn('category_id',json_decode(getSetting($data->area_name.'_'.$data->part.'_categories'))??[])->where('status',1)->orderByDesc('stock_quantity')->limit(5)->get())
@php($slides = $products->take(3))
@php($cards = $products->slice(3, 2))
<section class="TechHero live-setting" data-live="{{$data->area_name.'_'.$data->part}}">
    <div class="{{gfx()['container']}}">
        <div class="thr-top @if($cards->isEmpty()) is-single @endif">

            {{-- Main stage: up to three product slides with thumbnails --}}
            <div class="thr-main">
                <div class="thr-stage">
                    <div class="thr-rail">
                        @foreach($slides as $k => $product)
                            <article class="thr-slide" id="thr-{{$data->part}}-{{$k}}">
                                <div class="thr-copy">
                                    <span class="thr-crumb">{{$product->category?->name}} / {{$product->name}}</span>
                                    <h2 class="thr-name">{{$product->name}}</h2>
                                    @if(!empty($product->excerpt))
                                        <p class="thr-excerpt">{{$product->excerpt}}</p>
                                    @endif
                                    <p class="thr-price">{{__("Starting at")}} <strong>{{$product->getPrice()}}</strong></p>
                                    <div class="thr-actions">
                                        @if($product->category)
                                            <a href="{{$product->category->webUrl()}}" class="thr-btn thr-btn-solid">
                                                {{__("Explore Collection")}}
                                                <i class="ri-arrow-right-up-line"></i>
                                            </a>
                                        @endif
                                        <a href="{{$product->webUrl()}}" class="thr-btn">{{__("Discover More")}}</a>
                                    </div>
                                </div>
                                <div class="thr-media">
                                    <img src="{{$product->imgUrl()}}" alt="{{$product->name}}" @if($k > 0) loading="lazy" @endif>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
                @if($slides->count() > 1)
                    <div class="thr-thumbs">
                        @foreach($slides as $k => $product)
                            <button type="button" class="thr-thumb" data-index="{{$k}}"
                                    aria-controls="thr-{{$data->part}}-{{$k}}" @if($k == 0) aria-current="true" @endif>
                                <img src="{{$product->imgUrl()}}" alt="" loading="lazy">
                                <span>
                                    <strong>{{$product->name}}</strong>
                                    <small>{{$product->getPrice()}}</small>
                                </span>
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Side: two featured product cards --}}
            @if($cards->isNotEmpty())
                <div class="thr-side">
                    @foreach($cards as $product)
                        <article class="thr-card">
                            <span class="thr-card-cat">{{$product->category?->name}}</span>
                            <h3 class="thr-card-name">
                                <a href="{{$product->webUrl()}}">{{$product->name}}</a>
                            </h3>
                            <strong class="thr-card-price">{{$product->getPrice()}}</strong>
                            <img src="{{$product->imgUrl()}}" alt="{{$product->name}}" loading="lazy">
                            <span class="thr-card-go" aria-hidden="true"><i class="ri-arrow-right-up-line"></i></span>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Feature pages --}}
        @php($pages = getPagesSet($data->area_name.'_'.$data->part.'_pages'))
        @if(count($pages) > 0)
            <ul class="thr-feats">
                @foreach($pages as $page)
                    <li class="thr-feat">
                        <span class="thr-feat-icon" aria-hidden="true"><i class="{{$page->icon}}"></i></span>
                        <span class="thr-feat-text">
                            <a href="{{$page->webUrl()}}">{{$page->title}}</a>
                            <small>{{$page->subtitle}}</small>
                        </span>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</section>
