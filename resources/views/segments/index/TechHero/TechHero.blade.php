@php
    $ids = json_decode((string) getSetting($data->area_name . '_' . $data->part . '_categories'), true);
    $ids = is_array($ids) ? array_values(array_filter($ids, 'is_numeric')) : [];
    $products = \App\Models\Product::with('category')->whereIn('category_id', $ids)->where('status', 1)
        ->orderByDesc('stock_quantity')->limit(5)->get();
    $heroes = $products->take(3)->values();
    $sides = $products->slice(3, 2)->values();
    $pages = collect(getPagesSet($data->area_name . '_' . $data->part . '_pages'));
    $image = imageSizeConvertValidate('product_image');
    $thumb = imageSizeConvertValidate('product_thumb');
@endphp
<x-ui.section :data="$data" class="tech-hero">
    @if($products->isEmpty())
        <x-ui.empty icon="ri-shopping-bag-3-line" :message="__('No products yet')"/>
    @else
        <div @class(['hero-grid', 'hero-grid--side' => $sides->isNotEmpty()])>
            <div class="hero-main">
                <x-ui.slider class="SliderHero" :items="['xs' => 1]" autoplay :interval="5000" :nav="false"
                             :gutter="0" :label="__('Featured products')">
                    @foreach($heroes as $product)
                        <article class="item pro-hero">
                            <div class="pro-hero__content">
                                <span class="pro-hero__eyebrow">
                                    @if($product->category)
                                        {{ $product->category->name }} /
                                    @endif
                                    {{ $product->name }}
                                </span>
                                <h2 class="pro-hero__title">{{ $product->name }}</h2>
                                @if(filled($product->excerpt))
                                    <p class="pro-hero__text">{{ $product->excerpt }}</p>
                                @endif
                                <p class="pro-hero__price">
                                    {{ __('Starting at') }} <strong>{{ $product->getPrice() }}</strong>
                                </p>
                                <div class="pro-hero__actions">
                                    @if($product->category)
                                        <x-ui.button :href="$product->category->webUrl()" icon="ri-arrow-left-up-line x-flip-ltr">
                                            {{ __('Explore Collection') }}
                                        </x-ui.button>
                                    @endif
                                    <x-ui.button :href="$product->webUrl()" variant="outline">
                                        {{ __('Discover More') }}
                                    </x-ui.button>
                                </div>
                            </div>
                            <x-ui.image class="pro-hero__img" :src="$product->imgUrl()" :alt="$product->name"
                                        :width="$image[0]" :height="$image[1]" :lazy="!$loop->first"/>
                        </article>
                    @endforeach
                </x-ui.slider>
                @if($heroes->count() > 1)
                    <div class="box-v">
                        @foreach($heroes as $product)
                            <button type="button" @class(['prevw-item', 'active' => $loop->first]) data-index="{{ $loop->index }}"
                                    @if($loop->first) aria-current="true" @endif>
                                <x-ui.image :src="$product->thumbUrl()" alt="" :width="$thumb[0]" :height="$thumb[1]"/>
                                <span>
                                    <strong>{{ $product->name }}</strong>
                                    <small>{{ $product->getPrice() }}</small>
                                </span>
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            @if($sides->isNotEmpty())
                <div class="hero-side">
                    @foreach($sides as $product)
                        <article class="side-card">
                            @if($product->category)
                                <span class="side-card__eyebrow">{{ $product->category->name }}</span>
                            @endif
                            <h3 class="side-card__title">
                                <a class="side-card__link" href="{{ $product->webUrl() }}">{{ $product->name }}</a>
                            </h3>
                            @if(filled($product->excerpt))
                                <p class="side-card__text">{{ $product->excerpt }}</p>
                            @endif
                            <strong class="side-card__price">{{ $product->getPrice() }}</strong>
                            <x-ui.image class="side-card__img" :src="$product->imgUrl()" :alt="$product->name"
                                        :width="$image[0]" :height="$image[1]"/>
                            <span class="side-card__icon" aria-hidden="true">
                                <i class="ri-arrow-up-right-line"></i>
                            </span>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    @endif

    @if($pages->isNotEmpty())
        <ul class="hero-features">
            @foreach($pages as $page)
                <li class="hero-feature">
                    @if(filled($page->icon))
                        <i class="{{ $page->icon }}" aria-hidden="true"></i>
                    @endif
                    <p>
                        <a href="{{ $page->webUrl() }}"><strong>{{ $page->title }}</strong></a>
                        @if(filled($page->subtitle))
                            <span>{{ $page->subtitle }}</span>
                        @endif
                    </p>
                </li>
            @endforeach
        </ul>
    @endif
</x-ui.section>
