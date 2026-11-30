<x-ui.slider class="cat-logos" :items="['xs' => 2, 'sm' => 3, 'lg' => 4, 'xl' => 6]" :autoplay="true"
             :gutter="20" :label="filled($catTitle) ? $catTitle : __('Categories')">
    @foreach($cats as $category)
        <div class="cat-logo-slide">
            <a href="{{ $category->webUrl() }}" class="cat-logo" title="{{ $category->name }}">
                <x-ui.image :src="$category->imgUrl()" :alt="$category->name" width="160" height="64"/>
            </a>
        </div>
    @endforeach
</x-ui.slider>
