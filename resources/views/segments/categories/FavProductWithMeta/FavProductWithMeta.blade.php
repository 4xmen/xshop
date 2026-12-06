@php($productFav = getCategoryProductBySetting($data->area_name.'_'.$data->part,1))
@if(count($productFav) > 0)
    @php($product = $productFav[0])
    <section class="FavProductWithMeta live-setting" data-live="{{$data->area_name.'_'.$data->part}}">
        <div class="{{gfx()['container']}}">
            <div class="fpm-card">

                {{-- Product image --}}
                <a href="{{$product->webUrl()}}" class="fpm-media" tabindex="-1" aria-hidden="true">
                    <img src="{{$product->originalOptimizedImageUrl()}}" alt="" loading="lazy">
                </a>

                {{-- Name, specs and price --}}
                <div class="fpm-info">
                    <p class="fpm-eyebrow">{{getSetting($data->area_name.'_'.$data->part.'_title')}}</p>
                    <h2 class="fpm-name">
                        <a href="{{$product->webUrl()}}">{{$product->name}}</a>
                    </h2>
                    @if($product->excerpt)
                        <p class="fpm-excerpt">{{strip_tags($product->excerpt)}}</p>
                    @endif

                    @if(count($product->fullMeta(4)) > 0)
                        <ul class="fpm-meta">
                            @foreach($product->fullMeta(4) as $meta)
                                <li>
                                    <span class="fpm-icon" aria-hidden="true">
                                        <i class="{{$meta['data']['icon']}}"></i>
                                    </span>
                                    <span class="fpm-spec">
                                        <span class="fpm-label">{{$meta['data']['label']}}</span>
                                        <span class="fpm-value">{!! $meta['human_value'] !!}</span>
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                    @endif

                    <div class="fpm-foot">
                        <div class="prices">
                            @if($product->hasDiscount())
                                <span class="old-price">{{$product->oldPrice()}}</span>
                            @endif
                            <span class="price">{{$product->getPrice()}}</span>
                        </div>
                        <a href="{{$product->webUrl()}}" class="fpm-cta">
                            {{__("View product")}}
                            <i class="ri-arrow-right-line"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endif
