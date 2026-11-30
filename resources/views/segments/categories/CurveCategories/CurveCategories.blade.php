@php
    $cats = collect(getCategorySubCatsBySetting($data->area_name . '_' . $data->part . '_category'));
    $catTitle = partSetting($data, 'title');
@endphp
<x-ui.section :data="$data" id="CurveCategories" :container="false" spacing="flush">
    <div class="curve-cat-edge curve-cat-edge--top" aria-hidden="true"></div>
    <div class="curve-cat-body">
        <x-ui.heading :title="$catTitle" align="center" class="{{ gfx()['container'] ?? 'container' }}"/>
        @if($cats->isEmpty())
            <div class="{{ gfx()['container'] ?? 'container' }}">
                <x-ui.empty icon="ri-folder-3-line" :message="__('No categories yet')"/>
            </div>
        @else
            <x-ui.slider id="curve-slider-cat" class="curve-cat-slider"
                         :items="['xs' => 1, 'sm' => 2, 'lg' => 3, 'xl' => 5]" :autoplay="true" :interval="8000"
                         :controls="true" :center="true" :edge="40" :gutter="12"
                         :label="filled($catTitle) ? $catTitle : __('Categories')">
                @foreach($cats as $cat)
                    <div class="item slider-content">
                        <a href="{{ $cat->webUrl() }}" class="curve-cat-item">
                            <x-ui.image :src="$cat->imgUrl()" :alt="$cat->name" width="400" height="500"/>
                            <span class="curve-cat-name">{{ $cat->name }}</span>
                        </a>
                    </div>
                @endforeach
            </x-ui.slider>
        @endif
    </div>
    <div class="curve-cat-edge curve-cat-edge--bottom" aria-hidden="true"></div>
</x-ui.section>
