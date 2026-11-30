<p class="product-rating">
    <i class="ri-star-fill" aria-hidden="true"></i>
    <span class="x-sr-only">{{ __('Rate') }}</span>
    <span>{{ number_format($rating, 1) }}</span>
    <span class="product-rating__count">({{ number_format((int) $product->rating_count) }})</span>
</p>
