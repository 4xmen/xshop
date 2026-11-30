@php
    $layout = partSetting($data, 'layout', 'grid');
    if (!in_array($layout, ['grid', 'slider', 'logos'])) {
        $layout = 'grid';
    }
    $limit = (int) partSetting($data, 'limit', 4) ?: 4;
    $cats = collect(getCategorySubCatsBySetting($data->area_name . '_' . $data->part . '_category', $limit));
    $catTitle = partSetting($data, 'title');
@endphp
<x-ui.section :data="$data" class="cat--{{ $layout }}">
    <x-ui.heading :title="$catTitle" :align="$layout === 'logos' ? 'center' : 'start'"/>
    @if($cats->isEmpty())
        <x-ui.empty icon="ri-folder-3-line" :message="__('No categories yet')"/>
    @elseif($layout === 'logos')
        @include('segments.categories.CategoriesGrid.inc.logos')
    @elseif($layout === 'slider')
        <x-ui.slider class="cat-slider" :items="['xs' => 2, 'md' => 3, 'lg' => 4]" :autoplay="true"
                     :label="filled($catTitle) ? $catTitle : __('Categories')">
            @foreach($cats as $category)
                <div class="cat-grid-item">
                    <x-ui.category-card :category="$category"/>
                </div>
            @endforeach
        </x-ui.slider>
    @else
        <div class="cat-grid-list" style="--cat-cols: {{ $cats->count() }}">
            @foreach($cats as $category)
                <x-ui.category-card class="cat-grid-item" :category="$category"/>
            @endforeach
        </div>
    @endif
</x-ui.section>
