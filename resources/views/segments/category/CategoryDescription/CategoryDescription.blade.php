<x-ui.section :data="$data">
    @isset($category)
        <div class="cat-desc">
            <div class="cat-desc-text">
                <x-ui.heading :title="$category->name" :level="1"/>
                @if(filled($category->description))
                    <div class="cat-desc-body">{{ $category->description }}</div>
                @endif
            </div>
            <div class="cat-desc-media">
                <x-ui.image :src="$category->imgUrl()" :alt="$category->name" width="800" height="600" :lazy="false"/>
            </div>
        </div>
    @else
        <x-ui.empty icon="ri-folder-3-line" :message="__('No categories yet')"/>
    @endisset
</x-ui.section>
