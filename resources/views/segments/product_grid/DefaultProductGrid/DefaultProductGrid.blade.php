@php
    $cardPreset = $cardPreset ?? [];
    $cardPart = $cardPart ?? 'DefaultProductGrid';
    $cardAttributes = isset($attributes) && $attributes instanceof \Illuminate\View\ComponentAttributeBag ? $attributes : null;
    $opt = function (string $key, $default = null) use ($cardPreset, $cardPart) {
        if (array_key_exists($key, $cardPreset)) {
            return $cardPreset[$key];
        }
        $value = getSetting('product-grid_' . $cardPart . '_' . $key);
        return $value === null || $value === '' || $value === false ? $default : $value;
    };
    $variant = $cardAttributes?->get('variant') ?? $opt('variant', 'default');
    $variant = in_array($variant, ['default', 'horizontal', 'minimal', 'boxed', 'editorial'], true) ? $variant : 'default';
    $thumb = imageSizeConvertValidate('product_thumb');
    $available = $product->isAvailable();
    $discount = $available && $product->hasDiscount();
    $altImage = (bool) $opt('hover_image', false) && $product->getMedia()->count() > 1;
    $showEyebrow = (bool) $opt('show_category', true);
    $cardCategory = $showEyebrow ? $product->category?->name : null;
    $rating = (float) $product->average_rating;
    $rated = $rating > 0 && (int) $product->rating_count > 0;
    $symbol = (string) config('app.currency.symbol');
    $splitPrice = function ($text) use ($symbol) {
        $text = trim((string) $text);
        $suffix = ' ' . $symbol;
        if ($symbol !== '' && str_ends_with($text, $suffix)) {
            return [mb_substr($text, 0, mb_strlen($text) - mb_strlen($suffix)), $symbol];
        }
        return [$text, null];
    };
    [$priceAmount, $priceCurrency] = $available ? $splitPrice($product->getPrice()) : [null, null];
    [$oldAmount] = $discount ? $splitPrice($product->oldPrice()) : [null];
    $nowValue = str_replace(',', '', (string) $priceAmount);
    $wasValue = str_replace(',', '', (string) $oldAmount);
    $hasOld = $discount && is_numeric($nowValue) && is_numeric($wasValue) && (float) $wasValue > (float) $nowValue;
    $percent = $hasOld ? (int) round((1 - (float) $nowValue / (float) $wasValue) * 100) : 0;
    $cartUrl = route('client.product-card-toggle', $product->slug);
    $excerpt = $variant === 'editorial' ? \Illuminate\Support\Str::limit(trim(strip_tags((string) $product->excerpt)), 180) : '';
@endphp
<article @class(['DefaultProductGrid', 'xshop-product-item', 'x-card', 'x-card--link', 'is-unavailable' => !$available]) data-variant="{{ $variant }}">
    <div @class(['x-card__media', 'product-media', 'has-alt' => $altImage])>
        <x-ui.image class="product-img" :src="$product->thumbUrl()" :alt="$product->name" :width="$thumb[0]" :height="$thumb[1]"/>
        @if($altImage)
            <x-ui.image class="product-img product-img--alt" :src="$product->thumbUrl2()" alt="" :width="$thumb[0]" :height="$thumb[1]"/>
        @endif
        @if(!$available || ($discount && !$hasOld) || ($variant === 'editorial' && $percent > 0))
            <div class="product-flags">
                @if(!$available)
                    <span class="x-badge x-badge--neutral">{{ __('Unavailable') }}</span>
                @elseif($discount && !$hasOld)
                    <span class="x-badge x-badge--danger">{{ __('Sale') }}</span>
                @else
                    <span class="x-badge x-badge--danger product-off" dir="ltr">&minus;{{ $percent }}%</span>
                @endif
            </div>
        @endif
        @if($variant !== 'horizontal')
            @include('segments.product_grid.DefaultProductGrid.inc.actions')
        @endif
        @if($variant === 'boxed' && $available)
            <a href="{{ $cartUrl }}" class="add-to-card x-btn x-btn--sm product-quick">
                <i class="ri-shopping-bag-3-line" aria-hidden="true"></i>
                <span>{{ __('Add to card') }}</span>
            </a>
        @endif
    </div>
    <div class="x-card__body">
        @if($showEyebrow)
            <p class="product-eyebrow">{{ $cardCategory }}</p>
        @endif
        @if($variant === 'editorial')
            <div class="product-headline">
                <h3 class="x-card__title product-title">
                    <a href="{{ $product->webUrl() }}">{{ $product->name }}</a>
                </h3>
                @include('segments.product_grid.DefaultProductGrid.inc.price')
            </div>
            <p class="product-excerpt">{{ $excerpt }}</p>
            <div class="product-foot">
                @if($rated)
                    @include('segments.product_grid.DefaultProductGrid.inc.rating')
                @endif
                @if($available)
                    <a href="{{ $cartUrl }}" class="add-to-card x-btn x-btn--tonal x-btn--sm x-btn--pill product-cta-pill">
                        <i class="ri-shopping-bag-3-line" aria-hidden="true"></i>
                        <span>{{ __('Add to card') }}</span>
                    </a>
                @endif
            </div>
        @else
            <h3 class="x-card__title product-title">
                <a href="{{ $product->webUrl() }}">{{ $product->name }}</a>
            </h3>
            @if($rated)
                @include('segments.product_grid.DefaultProductGrid.inc.rating')
            @endif
            <div class="product-buy">
                @if($available || in_array($variant, ['minimal', 'boxed'], true))
                    @include('segments.product_grid.DefaultProductGrid.inc.price')
                @endif
                @if($variant === 'minimal' && $available)
                    <a href="{{ $cartUrl }}" class="add-to-card x-btn x-btn--icon x-btn--sm product-cta-icon"
                       title="{{ __('Add to card') }}" aria-label="{{ __('Add to card') }}">
                        <i class="ri-shopping-bag-3-line" aria-hidden="true"></i>
                    </a>
                @endif
            </div>
            @if(in_array($variant, ['default', 'horizontal'], true))
                <div class="product-foot">
                    @if($available)
                        <a href="{{ $cartUrl }}" class="add-to-card x-btn x-btn--tonal x-btn--sm x-btn--block product-cta">
                            <i class="ri-shopping-bag-3-line" aria-hidden="true"></i>
                            <span>{{ __('Add to card') }}</span>
                        </a>
                    @else
                        <span class="x-btn x-btn--sm x-btn--block product-cta" aria-disabled="true">{{ __('Unavailable') }}</span>
                    @endif
                    @if($variant === 'horizontal')
                        @include('segments.product_grid.DefaultProductGrid.inc.actions')
                    @endif
                </div>
            @endif
        @endif
    </div>
</article>
