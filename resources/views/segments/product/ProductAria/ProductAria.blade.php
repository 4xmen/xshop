@php
    $layout = partSetting($data, 'layout', 'accordion');
    $layout = in_array($layout, ['accordion', 'tabs', 'stacked'], true) ? $layout : 'accordion';
    $category = $product->category;
    $media = $product->getMedia();
    $imageSize = imageSizeConvertValidate('product_image');
    $otherCategories = $category
        ? $product->categories()->where('id', '<>', $category->id)->get()
        : $product->categories()->get();
    $tags = $product->tags;
    $metas = $product->fullMeta();
    $hasTable = filled(trim((string) $product->table));
    $canRate = auth('customer')->check();
    $related = \App\Models\Product::whereIn('id', $product->relatedProduct())->get();
    $mosaic = $layout === 'stacked' && $media->count() > 1;
    $panels = array_filter([
        'desc' => __('Description'),
        'table' => $hasTable ? __('Product table') : null,
        'info' => !empty($metas) ? __('Information') : null,
        'rate' => $canRate ? __('Rate') : null,
    ]);
@endphp
<x-ui.section :data="$data" id="ProductAria" class="content product-page" spacing="tight">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb aria-breadcrumb">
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

    <div @class(['aria-top', 'aria-top--stacked' => $layout === 'stacked'])>
        <div class="aria-gallery">
            @if($mosaic)
                <div id="preview" class="aria-mosaic">
                    @foreach($media as $k => $item)
                        <a href="{{ $item->getUrl() }}" class="glightbox aria-mosaic__item" data-gallery="aria-products"
                           aria-label="{{ __('Zoom image') }} {{ $k + 1 }}">
                            <x-ui.image :src="$item->getUrl('product-image')" :alt="$product->name"
                                        :width="$imageSize[0]" :height="$imageSize[1]" :lazy="$k > 0"/>
                        </a>
                    @endforeach
                </div>
            @else
                <div id="preview" class="aria-preview">
                    <a href="{{ $product->originalImageUrl() }}" id="aria-main-img" class="glightbox aria-preview__link"
                       data-gallery="aria-products" aria-label="{{ __('Zoom image') }}">
                        <x-ui.image :src="$product->originalImageUrl()" :alt="$product->name"
                                    :width="$imageSize[0]" :height="$imageSize[1]" :lazy="false"/>
                    </a>
                </div>
                @if($media->count() > 1)
                    <x-ui.slider id="aria-img-slider" class="aria-thumbs" :items="['xs' => 3, 'sm' => 4, 'lg' => 5]"
                                 :nav="false" :loop="false" :gutter="8" :label="__('Product images')">
                        @foreach($media as $k => $item)
                            <a href="{{ $item->getUrl('product-image') }}" data-full="{{ $item->getUrl() }}"
                               class="aria-thumb" aria-label="{{ __('Show image') }} {{ $k + 1 }}">
                                <x-ui.image :src="$item->getUrl('product-image')" :alt="$product->name"
                                            :width="$imageSize[0]" :height="$imageSize[1]"/>
                            </a>
                        @endforeach
                    </x-ui.slider>
                @endif
            @endif
        </div>

        <div id="aria-product-detail" class="aria-detail">
            <div class="aria-detail__head">
                @php($hTag = pageHeading())<{{ $hTag }} class="aria-title">{{ $product->name }}</{{ $hTag }}>
                <div class="aria-actions">
                    <button type="button" class="fav-btn x-btn x-btn--outline x-btn--icon"
                            data-slug="{{ $product->slug }}" data-is-fav="{{ $product->isFav() }}"
                            data-bs-custom-class="custom-tooltip" data-bs-toggle="tooltip" data-bs-placement="auto"
                            title="{{ __('Add to / Remove from favorites') }}"
                            aria-label="{{ __('Add to / Remove from favorites') }}">
                        <i class="ri-heart-line" aria-hidden="true"></i>
                        <i class="ri-heart-fill" aria-hidden="true"></i>
                    </button>
                    <button type="button" class="compare-btn x-btn x-btn--outline x-btn--icon"
                            data-slug="{{ $product->slug }}"
                            data-bs-custom-class="custom-tooltip" data-bs-toggle="tooltip" data-bs-placement="auto"
                            title="{{ __('Add to/ Remove from compare list') }}"
                            aria-label="{{ __('Add to/ Remove from compare list') }}">
                        <i class="ri-scales-3-line" aria-hidden="true"></i>
                    </button>
                </div>
            </div>

            <div class="aria-price x-price">
                <span id="price" class="aria-price__now">{{ $product->getPrice() }}</span>
                @if($product->hasDiscount())
                    <del id="price-old" class="x-price__old">{{ $product->oldPrice() }}</del>
                @endif
            </div>

            @if(filled($product->excerpt))
                <div class="description aria-excerpt">
                    <p>{{ $product->excerpt }}</p>
                </div>
            @endif

            <div class="aria-buy">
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

            <dl class="aria-data">
                @if(filled($product->sku))
                    <div class="aria-product-data">
                        <dt>{{ __('SKU') }}</dt>
                        <dd><b>{{ $product->sku }}</b></dd>
                    </div>
                @endif
                @if($category || $otherCategories->isNotEmpty())
                    <div class="aria-product-data">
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
                    <div class="aria-product-data">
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
        </div>
    </div>

    <div @class(['aria-details', 'aria-details--' . $layout])>
        @if($layout === 'accordion')
            <div class="accordion" id="product-detail">
                @foreach($panels as $key => $label)
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button @class(['accordion-button', 'collapsed' => !$loop->first]) type="button"
                                    data-bs-toggle="collapse" data-bs-target="#{{ $key }}"
                                    aria-expanded="{{ $loop->first ? 'true' : 'false' }}" aria-controls="{{ $key }}">
                                {{ $label }}
                            </button>
                        </h2>
                        <div id="{{ $key }}" @class(['accordion-collapse', 'collapse', 'show' => $loop->first])
                             data-bs-parent="#product-detail">
                            <div class="accordion-body">
                                @include('segments.product.ProductAria.inc.panel', ['key' => $key])
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @elseif($layout === 'tabs')
            <div class="aria-tabs" role="tablist" aria-label="{{ __('Product details') }}">
                @foreach($panels as $key => $label)
                    <button type="button" role="tab" class="aria-tab" id="aria-tab-{{ $key }}"
                            aria-controls="{{ $key }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                            @unless($loop->first) tabindex="-1" @endunless>
                        {{ $label }}
                    </button>
                @endforeach
            </div>
            @foreach($panels as $key => $label)
                <div id="{{ $key }}" class="aria-panel" role="tabpanel" aria-labelledby="aria-tab-{{ $key }}"
                     tabindex="0" @unless($loop->first) hidden @endunless>
                    @include('segments.product.ProductAria.inc.panel', ['key' => $key])
                </div>
            @endforeach
        @else
            @foreach($panels as $key => $label)
                <section id="{{ $key }}" class="aria-panel" aria-labelledby="aria-head-{{ $key }}">
                    <h2 class="x-title x-title--sm" id="aria-head-{{ $key }}">{{ $label }}</h2>
                    @include('segments.product.ProductAria.inc.panel', ['key' => $key])
                </section>
            @endforeach
        @endif
    </div>

    @if($related->isNotEmpty())
        <div class="aria-related">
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
            <a href="{{ $item->getUrl() }}" @class(['glightbox' => !$mosaic]) data-gallery="aria-products" tabindex="-1">
                <x-ui.image :src="$item->getUrl('product-image')" id="hidden-img-{{ $k }}" :alt="$product->name"
                            :width="$imageSize[0]" :height="$imageSize[1]"/>
            </a>
        @endforeach
    </div>
</x-ui.section>
