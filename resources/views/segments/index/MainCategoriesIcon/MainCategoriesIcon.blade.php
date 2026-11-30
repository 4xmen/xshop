@php
    $limit = max(1, min(12, (int) partSetting($data, 'limit', 4) ?: 4));
    $categories = \App\Models\Category::whereNull('parent_id')->orderBy('sort')->limit($limit)->get();
@endphp
<x-ui.section :data="$data">
    <x-ui.heading :title="partSetting($data, 'title')" align="center"/>
    @if($categories->isEmpty())
        <x-ui.empty icon="ri-folder-3-line" :message="__('No categories yet')"/>
    @else
        <ul class="cat-icon-box">
            @foreach($categories as $category)
                <li>
                    <a class="main-category" href="{{ $category->webUrl() }}">
                        <span class="l-box">
                            <x-ui.image :src="$category->svgUrl()" alt="" width="96" height="96"/>
                        </span>
                        <span class="cat-name">{{ $category->name }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
    @endif
</x-ui.section>
