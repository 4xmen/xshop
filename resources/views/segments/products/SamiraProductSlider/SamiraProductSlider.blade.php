@php
    $key = $data->area_name.'_'.$data->part;
    $products = getCategoryProductBySetting($key.'_category', getSetting($key.'_limit') ?: 4);
    $pattern = 'upload/images/'.$data->area_name.'.'.$data->part.'.webp';
@endphp
<section class="SamiraProductSlider live-setting" data-live="{{$key}}">
    <div class="{{gfx()['container']}}">
        <div class="sm-stage"
             @if(file_exists(public_path($pattern))) style="--sm-pattern: url('{{asset($pattern)}}')" @endif>

            {{-- Section title --}}
            <h2 class="sm-title">{{getSetting($key.'_title')}}</h2>

            {{-- Slides --}}
            <div class="sm-track">
                @foreach($products as $product)
                    <div class="sm-slide">
                        <div class="sm-grid">
                            <div class="sm-text">
                                <h3 class="sm-name">
                                    <a href="{{$product->webUrl()}}">{{$product->name}}</a>
                                </h3>
                                @if(trim(strip_tags($product->excerpt)) != '')
                                    <p class="sm-excerpt">{{strip_tags($product->excerpt)}}</p>
                                @endif
                                <div class="sm-price">
                                    <span>{{$product->getPrice()}}</span>
                                    @if($product->hasDiscount())
                                        <del>{{$product->oldPrice()}}</del>
                                    @endif
                                </div>
                                <a href="{{$product->webUrl()}}" class="sm-cta">
                                    {{__("View product")}}
                                    <i class="ri-arrow-right-line"></i>
                                </a>
                            </div>
                            <a class="sm-media" href="{{$product->webUrl()}}" tabindex="-1" aria-hidden="true">
                                <img src="{{$product->imgUrl()}}" alt="" loading="lazy">
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Thumbnails, counter and arrows --}}
            @if($products->count() > 1)
                <div class="sm-bar">
                    <div class="sm-thumbs">
                        @foreach($products as $i => $product)
                            <button type="button" class="sm-thumb" aria-label="{{$product->name}}">
                                <img src="{{$product->thumbUrl()}}" alt="" loading="lazy">
                            </button>
                        @endforeach
                    </div>
                    <div class="sm-nav">
                        <span class="sm-count"><b class="sm-current">01</b> / {{str_pad($products->count(), 2, '0', STR_PAD_LEFT)}}</span>
                        <button type="button" class="sm-prev" aria-label="{{__("Previous")}}">
                            <i class="ri-arrow-left-s-line"></i>
                        </button>
                        <button type="button" class="sm-next" aria-label="{{__("Next")}}">
                            <i class="ri-arrow-right-s-line"></i>
                        </button>
                    </div>
                </div>
            @endif
        </div>
    </div>
</section>
