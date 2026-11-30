<div class="product-actions">
    <button type="button" class="fav-btn x-btn x-btn--ghost x-btn--icon x-btn--sm"
            data-slug="{{ $product->slug }}" data-is-fav="{{ $product->isFav() }}"
            data-bs-custom-class="custom-tooltip" data-bs-toggle="tooltip" data-bs-placement="auto"
            title="{{ __('Add to / Remove from favorites') }}"
            aria-label="{{ __('Add to / Remove from favorites') }}">
        <i class="ri-heart-line" aria-hidden="true"></i>
        <i class="ri-heart-fill" aria-hidden="true"></i>
    </button>
    <button type="button" class="compare-btn x-btn x-btn--ghost x-btn--icon x-btn--sm"
            data-slug="{{ $product->slug }}"
            data-bs-custom-class="custom-tooltip" data-bs-toggle="tooltip" data-bs-placement="auto"
            title="{{ __('Add to/ Remove from compare list') }}"
            aria-label="{{ __('Add to/ Remove from compare list') }}">
        <i class="ri-scales-3-line" aria-hidden="true"></i>
    </button>
</div>
