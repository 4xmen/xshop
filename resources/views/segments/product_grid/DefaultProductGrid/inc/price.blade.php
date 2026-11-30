@if($available)
    <div class="product-price">
        @if($hasOld)
            <div class="product-price__was">
                <del class="x-price__old">{{ $oldAmount }}</del>
                @if($percent > 0 && $variant !== 'editorial')
                    <span class="x-badge x-badge--danger product-off" dir="ltr">&minus;{{ $percent }}%</span>
                @endif
            </div>
        @endif
        @if($priceCurrency !== null)
            <p class="x-price product-price__now">
                <span class="product-price__amount">{{ $priceAmount }}</span>
                <span class="product-price__currency">{{ $priceCurrency }}</span>
            </p>
        @else
            <p class="product-price__ask">{{ $priceAmount }}</p>
        @endif
    </div>
@else
    <p class="product-price__ask">{{ __('Unavailable') }}</p>
@endif
