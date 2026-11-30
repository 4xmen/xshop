@php
    $categories = collect(getCategoriesSet($data->area_name . '_' . $data->part . '_categories'));
@endphp
<x-ui.section :data="$data">
    @if($categories->isEmpty())
        <x-ui.empty icon="ri-folder-3-line" :message="__('No categories yet')"/>
    @else
        <div class="solid-grid-container">
            @foreach($categories as $category)
                <article class="solid-grid-item x-card x-card--link">
                    <div class="x-card__media">
                        <x-ui.image :src="$category->imgUrl()" :alt="$category->name" width="800" height="800"/>
                    </div>
                    <h3 class="x-card__title solid-title">
                        <a href="{{ $category->webUrl() }}">{{ $category->name }}</a>
                    </h3>
                </article>
            @endforeach
        </div>
    @endif
</x-ui.section>
