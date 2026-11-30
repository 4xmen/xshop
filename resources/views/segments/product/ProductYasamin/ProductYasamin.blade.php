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
@endphp
<x-ui.section :data="$data" id="ProductYasamin" class="product-page" spacing="tight">
    <div class="yac-layout">
        <div class="yac-info">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb yac-breadcrumb">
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
            @php($hTag = pageHeading())<{{ $hTag }} class="yac-title">{{ $product->name }}</{{ $hTag }}>

            <div class="yac-product-data yac-rating">
                <rate-input xtitle="{{ __('Rate') }}" xname="" :xvalue="{{ (float) $product->average_rating }}"></rate-input>
            </div>

            @if(filled($product->sku))
                <div class="yac-product-data yac-row">
                    <span>{{ __('SKU') }}:</span>
                    <b>{{ $product->sku }}</b>
                </div>
            @endif

            <div class="yac-price x-price">
                <span id="price" class="yac-price__now">{{ $product->getPrice() }}</span>
                @if($product->hasDiscount())
                    <del id="price-old" class="x-price__old">{{ $product->oldPrice() }}</del>
                @endif
            </div>

            <div class="yac-buy">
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
                           class="add-to-card x-btn x-btn--lg x-btn--block">
                            <i class="ri-shopping-bag-3-line" aria-hidden="true"></i>
                            {{ __('Add to card') }}
                        </a>
                    @endif
                @else
                    <span class="x-btn x-btn--lg x-btn--block x-btn--outline" aria-disabled="true">
                        <i class="ri-shopping-bag-3-line" aria-hidden="true"></i>
                        {{ __('Not available') }}
                    </span>
                @endif
            </div>

            <h2 class="x-title x-title--sm">{{ __('Description') }}</h2>
            <div class="yac-description">
                @if(filled($product->excerpt))
                    <p class="yac-excerpt">{{ $product->excerpt }}</p>
                @endif
                <div class="x-prose yac-prose">
                    {!! fixShortCode($product->description) !!}
                    @if(filled(trim((string) $product->table)))
                        {!! $product->table !!}
                    @endif
                </div>

                @if(!empty($metas))
                <div class="yac-scroll">
                    <table class="table table-striped yac-meta">
                        <tr class="text-center">
                            <th class="w-50">{{ __('Item') }}</th>
                            <th>{{ __('Value') }}</th>
                        </tr>
                        @foreach($metas as $meta)
                            <tr>
                                <td>
                                    <i class="{{ $meta['data']->icon }}" aria-hidden="true"></i>
                                    {{ $meta['data']->label }}
                                </td>
                                <td class="text-center">{!! $meta['human_value'] !!}</td>
                            </tr>
                        @endforeach
                    </table>
                </div>
                @endif

                @if(auth('customer')->check())
                    <form id="rating-form" method="post" data-url="{{ route('client.rate') }}" class="yac-rate">
                        @csrf
                        <input type="hidden" name="rateable_id" value="{{ $product->id }}">
                        <input type="hidden" name="rateable_type" value="{{ \App\Models\Product::class }}">
                        @foreach($product->evaluations() as $e)
                            <rate-input xtitle="{{ $e->title }}" xname="rate[{{ $e->id }}]"
                                        :xvalue="{{ detectRateCustomer(\App\Models\Product::class, $product->id, $e->id) }}"></rate-input>
                            <hr>
                        @endforeach
                        <button type="submit" class="x-btn x-btn--block">
                            <i class="ri-send-plane-line" aria-hidden="true"></i>
                            {{ __('Send') }}
                        </button>
                    </form>
                @endif
            </div>

            @if($category || $otherCategories->isNotEmpty())
                <div class="yac-product-data">
                    <span>{{ __('Categories') }}:</span>
                    @foreach($otherCategories as $cat)
                        <a href="{{ $cat->webUrl() }}">{{ $cat->name }}</a>@if(!$loop->last || $category),@endif
                    @endforeach
                    @if($category)
                        <a href="{{ $category->webUrl() }}">{{ $category->name }}</a>
                    @endif
                </div>
            @endif
            @if($tags->isNotEmpty())
                <div class="yac-product-data">
                    <span>{{ __('Tags') }}:</span>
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
                </div>
            @endif
        </div>

        <div class="yac-gallery">
            <div id="yac-images">
                <div id="preview" class="yac-mosaic">
                    @forelse($media as $k => $item)
                        <a href="{{ $item->getUrl('product-image') }}" class="glightbox item" data-gallery="yac-products"
                           aria-label="{{ __('Zoom image') }} {{ $k + 1 }}">
                            <x-ui.image :src="$item->getUrl('product-image')" :alt="$product->name"
                                        :width="$imageSize[0]" :height="$imageSize[1]" :lazy="$k > 0"/>
                        </a>
                    @empty
                        <span class="item">
                            <x-ui.image :src="$product->imgUrl()" :alt="$product->name"
                                        :width="$imageSize[0]" :height="$imageSize[1]" :lazy="false"/>
                        </span>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    @if($related->isNotEmpty())
        <div class="yac-related">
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
            <a href="{{ $item->getUrl() }}" tabindex="-1">
                <x-ui.image :src="$item->getUrl('product-image')" id="hidden-img-{{ $k }}" :alt="$product->name"
                            :width="$imageSize[0]" :height="$imageSize[1]"/>
            </a>
        @endforeach
    </div>
</x-ui.section>
