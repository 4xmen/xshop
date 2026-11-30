@php
    $category = $product->category;
    $media = $product->getMedia();
    $imageSize = imageSizeConvertValidate('product_image');
    $otherCategories = $category
        ? $product->categories()->where('id', '<>', $category->id)->get()
        : $product->categories()->get();
    $tags = $product->tags;
    $metas = $product->fullMeta();
    $related = \App\Models\Product::whereIn('id', $product->relatedProduct())->get();
    $panels = array_filter([
        'desc' => __('Description'),
        'table' => filled(trim((string) $product->table)) ? __('Product table') : null,
        'info' => !empty($metas) ? __('Information') : null,
        'rate' => auth('customer')->check() ? __('Rate') : null,
    ]);
@endphp
<x-ui.section :data="$data" id="ProductKaren" class="content product-page" spacing="tight">
    @include('components.err')
    <div class="karen-top">
        <div class="karen-gallery">
            <div id="preview" class="karen-preview">
                <a href="{{ $product->originalImageUrl() }}" id="karen-main-img" class="glightbox"
                   data-gallery="karen-products" aria-label="{{ __('Zoom image') }}">
                    <x-ui.image :src="$product->originalImageUrl()" :alt="$product->name"
                                :width="$imageSize[0]" :height="$imageSize[1]" :lazy="false"/>
                </a>
            </div>
            @if($media->count() > 1)
                <x-ui.slider id="karen-img-slider" class="karen-thumbs" :items="['xs' => 3, 'sm' => 4, 'lg' => 5]"
                             :nav="false" :loop="false" :gutter="8" :label="__('Product images')">
                    @foreach($media as $k => $item)
                        <a href="{{ $item->getUrl('product-image') }}" data-full="{{ $item->getUrl() }}"
                           class="karen-thumb" aria-label="{{ __('Show image') }} {{ $k + 1 }}">
                            <x-ui.image :src="$item->getUrl('product-image')" :alt="$product->name"
                                        :width="$imageSize[0]" :height="$imageSize[1]"/>
                        </a>
                    @endforeach
                </x-ui.slider>
            @endif
        </div>

        <div id="karen-product-detail" class="karen-detail">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb karen-breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ homeUrl() }}">{{ config('app.name') }}</a>
                    </li>
                    @if($category)
                        <li class="breadcrumb-item">
                            <a href="{{ $category->webUrl() }}">{{ $category->name }}</a>
                        </li>
                    @endif
                    <li class="breadcrumb-item active" aria-current="page">{{ $product->name }}</li>
                </ol>
            </nav>

            @php($hTag = pageHeading())<{{ $hTag }} class="karen-title">{{ $product->name }}</{{ $hTag }}>

            @if(filled($product->excerpt))
                <div class="description karen-excerpt">
                    <p>{{ $product->excerpt }}</p>
                </div>
            @endif

            <div class="karen-price x-price">
                <span id="price" class="karen-price__now">{{ $product->getPrice() }}</span>
                @if($product->hasDiscount())
                    <del id="price-old" class="x-price__old">{{ $product->oldPrice() }}</del>
                @endif
            </div>

            <dl class="karen-data">
                @if(filled($product->sku))
                    <div class="karen-product-data">
                        <dt>{{ __('SKU') }}</dt>
                        <dd><b>{{ $product->sku }}</b></dd>
                    </div>
                @endif
                @if($category || $otherCategories->isNotEmpty())
                    <div class="karen-product-data">
                        <dt>{{ __('Categories') }}</dt>
                        <dd>
                            @foreach($otherCategories as $cat)
                                <a href="{{ $cat->webUrl() }}">{{ $cat->name }}</a>@if(!$loop->last || $category),@endif
                            @endforeach
                            @if($category)
                                <a href="{{ $category->webUrl() }}">{{ $category->name }}</a>
                            @endif
                        </dd>
                    </div>
                @endif
                @if($tags->isNotEmpty())
                    <div class="karen-product-data">
                        <dt>{{ __('Tags') }}</dt>
                        <dd>
                            <ul class="x-chips">
                                @foreach($tags as $tag)
                                    <li>
                                        <a href="{{ tagUrl($tag->slug) }}" class="tag">
                                            <i class="ri-price-tag-line" aria-hidden="true"></i>
                                            {{ $tag->name }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </dd>
                    </div>
                @endif
            </dl>

            <div class="karen-actions">
                <button type="button" class="fav-btn x-btn x-btn--outline x-btn--sm"
                        data-slug="{{ $product->slug }}" data-is-fav="{{ $product->isFav() }}">
                    <i class="ri-heart-line" aria-hidden="true"></i>
                    <i class="ri-heart-fill" aria-hidden="true"></i>
                    {{ __('Toggle favorite') }}
                </button>
                <button type="button" class="compare-btn x-btn x-btn--outline x-btn--sm"
                        data-slug="{{ $product->slug }}">
                    <i class="ri-scales-3-line" aria-hidden="true"></i>
                    {{ __('Add to compare list') }}
                </button>
            </div>

            <div class="karen-buy">
                @if($product->stock_status == 'IN_STOCK')
                    @if($product->quantities()->count()>0)
                        <quantities-add-to-card
                            :qz='@json($product->quantities)'
                            :props='@json(usableProp($category?->props))'
                            currency="{{config('app.currency.symbol')}}"
                            card-link="{{ route('client.product-card-toggle',$product->slug) }}"
                            :translate='@json(['add-to-card' => __('Add to card')])'
                            @if($product->hasDiscount())
                                :discount='@json($product->activeDiscounts()->first())'
                            @endif
                        ></quantities-add-to-card>
                    @else
                        <a href="{{ route('client.product-card-toggle',$product->slug) }}"
                           class="add-to-card x-btn x-btn--lg">
                            <i class="ri-shopping-bag-3-line" aria-hidden="true"></i>
                            {{ __('Add to card') }}
                        </a>
                    @endif
                @else
                    <span class="x-btn x-btn--lg x-btn--outline" aria-disabled="true">
                        <i class="ri-shopping-bag-3-line" aria-hidden="true"></i>
                        {{ __('Not available') }}
                    </span>
                @endif
            </div>
        </div>
    </div>

    <div class="navtabs" role="tablist" aria-label="{{ __('Product details') }}">
        @foreach($panels as $key => $label)
            <button type="button" role="tab" @class(['navtab', 'active' => $loop->first]) data-target="{{ $key }}"
                    id="karen-tab-{{ $key }}" aria-controls="{{ $key }}"
                    aria-selected="{{ $loop->first ? 'true' : 'false' }}" @unless($loop->first) tabindex="-1" @endunless>
                {{ $label }}
            </button>
        @endforeach
    </div>
    @foreach($panels as $key => $label)
        <div id="{{ $key }}" @class(['tab-content', 'karen-panel', 'active' => $loop->first]) role="tabpanel"
             aria-labelledby="karen-tab-{{ $key }}" tabindex="0" @unless($loop->first) hidden @endunless>
            @include('segments.product.ProductKaren.inc.panel', ['key' => $key])
        </div>
    @endforeach

    @if($related->isNotEmpty())
        <div class="karen-related">
            <x-ui.heading :title="__('Related products')"/>
            <x-ui.slider id="rel-products" :items="['xs' => 2, 'md' => 3, 'lg' => 4]" :autoplay="true"
                         :label="__('Related products')">
                @foreach($related as $p)
                    <x-ui.product-card :product="$p"/>
                @endforeach
            </x-ui.slider>
        </div>
    @endif

    <div id="hidden-images" hidden>
        @foreach($media as $k => $item)
            <a href="{{ $item->getUrl() }}" class="glightbox" data-gallery="karen-products" tabindex="-1">
                <x-ui.image :src="$item->getUrl('product-image')" id="hidden-img-{{ $k }}" :alt="$product->name"
                            :width="$imageSize[0]" :height="$imageSize[1]"/>
            </a>
        @endforeach
    </div>
</x-ui.section>
