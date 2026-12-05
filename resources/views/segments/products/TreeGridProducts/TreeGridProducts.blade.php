@php
    $key = $data->area_name.'_'.$data->part;
    $promos = [
        ['class' => 'tg-promo-x', 'badge' => getSetting($key.'_badgex'), 'products' => getCategoryProductBySetting($key.'_categoryx', 6)],
        ['class' => 'tg-promo-y', 'badge' => getSetting($key.'_badgey'), 'products' => getCategoryProductBySetting($key.'_categoryy', 6)],
    ];
@endphp
<section class='TreeGridProducts live-setting' data-live="{{$key}}">
    <div class="{{gfx()['container']}}">
        <div class="tg-bento">

            {{-- Main box: title and a row of product cards --}}
            <div class="tg-main">
                <div class="tg-head">
                    <h2 class="tg-title">{{getSetting($key.'_title')}}</h2>
                    <div class="tg-arrows">
                        <button type="button" class="tg-prev" aria-label="{{__("Previous")}}">
                            <i class="ri-arrow-left-s-line"></i>
                        </button>
                        <button type="button" class="tg-next" aria-label="{{__("Next")}}">
                            <i class="ri-arrow-right-s-line"></i>
                        </button>
                    </div>
                </div>
                <div class="tg-rail">
                    @foreach(getCategoryProductBySetting($key.'_category') as $product)
                        <div class="tg-item">
                            @include(\App\Models\Area::where('name','product-grid')->first()->defPart(),compact('product'))
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Promo boxes: badge and rotating products --}}
            @foreach($promos as $promo)
                <div class="tg-promo {{$promo['class']}}">
                    @if(trim($promo['badge'] ?? '') != '')
                        <span class="tg-badge">{{$promo['badge']}}</span>
                    @endif
                    <div class="tg-track">
                        @foreach($promo['products'] as $product)
                            <div class="tg-slide">
                                <a class="tg-pick" href="{{$product->webUrl()}}">
                                    <span class="tg-text">
                                        <span class="tg-name">{{$product->name}}</span>
                                        <span class="tg-price">{{$product->getPrice()}}</span>
                                        <span class="tg-link">
                                            {{__("View product")}}
                                            <i class="ri-arrow-right-line"></i>
                                        </span>
                                    </span>
                                    <span class="tg-frame">
                                        <img src="{{$product->thumbUrl()}}" alt="{{$product->name}}" loading="lazy">
                                    </span>
                                </a>
                            </div>
                        @endforeach
                    </div>
                    @if($promo['products']->count() > 1)
                        <div class="tg-dots">
                            @foreach($promo['products'] as $i => $product)
                                <button type="button" class="tg-dot" aria-label="{{$product->name}}"></button>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</section>
