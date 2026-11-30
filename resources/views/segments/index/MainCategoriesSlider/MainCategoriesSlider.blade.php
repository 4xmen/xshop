@php
    $layout = partSetting($data, 'layout', 'slider');
    $layout = in_array($layout, ['slider', 'grid', 'icons'], true) ? $layout : 'slider';
    $limit = max(1, min(24, (int) partSetting($data, 'limit', 10) ?: 10));
    $title = partSetting($data, 'title');
    $categories = \App\Models\Category::whereNull('parent_id')->orderBy('sort')->limit($limit)->get();
@endphp
<x-ui.section :data="$data" :variant="partSetting($data, 'variant', 'default')" class="main-cats--{{ $layout }}">
    <x-ui.heading :title="$title" :align="$layout === 'icons' ? 'center' : 'start'"/>
    @if($categories->isEmpty())
        <x-ui.empty icon="ri-folder-3-line" :message="__('No categories yet')"/>
    @elseif($layout === 'slider')
        <x-ui.slider :items="['xs' => 1, 'md' => 2, 'xl' => 3]" autoplay :interval="5000" :label="$title">
            @foreach($categories as $category)
                <div class="item">
                    <x-ui.category-card :category="$category" class="main-category"/>
                </div>
            @endforeach
        </x-ui.slider>
    @elseif($layout === 'grid')
        <div class="x-grid x-grid--4">
            @foreach($categories as $category)
                <x-ui.category-card :category="$category" class="main-category"/>
            @endforeach
        </div>
    @else
        <ul class="cat-icons">
            @foreach($categories as $category)
                <li>
                    <a class="cat-icon" href="{{ $category->webUrl() }}">
                        <span class="cat-icon__media">
                            <x-ui.image :src="$category->svgUrl()" alt="" width="96" height="96"/>
                        </span>
                        <span class="cat-icon__name">{{ $category->name }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
    @endif
</x-ui.section>
