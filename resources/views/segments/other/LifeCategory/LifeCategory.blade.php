@php
    $categories = getCategoriesSet($data->area_name . '_' . $data->part . '_categories');
@endphp
<x-ui.section :data="$data">
    @if($categories->isEmpty())
        <x-ui.empty icon="ri-folder-3-line" :message="__('No categories yet')"/>
    @else
        <div class="life-grid">
            @foreach($categories as $category)
                <article class="life-grid-item">
                    <x-ui.image :src="$category->imgUrl()" :alt="$category->name" width="600" height="400" class="life-grid-image"/>
                    <div class="life-content">
                        <span class="x-badge x-badge--solid">
                            {{ __('Products') }}: {{ number_format($category->products->count()) }}
                        </span>
                        <h3 class="life-title">
                            <a href="{{ $category->webUrl() }}">{{ $category->name }}</a>
                        </h3>
                        <span class="more" aria-hidden="true">
                            {{ __('Detail') }}
                            <i class="ri-arrow-left-up-line x-flip-ltr"></i>
                        </span>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</x-ui.section>
