@php
    $file = 'upload/images/' . $data->area_name . '.' . $data->part . '.webp';
    $image = is_file(public_path($file)) ? asset($file) : null;
    $categories = collect(getCategorySubCatsBySetting($data->area_name . '_' . $data->part . '_category'));
@endphp
<x-ui.section :data="$data">
    <div @class(['nata-content', 'x-grid', 'x-grid--split' => $image])>
        <div class="nata-text">
            <x-ui.heading :title="partSetting($data, 'title')" :subtitle="partSetting($data, 'subtitle')"/>
            @if($categories->isEmpty())
                <x-ui.empty icon="ri-folder-3-line" :message="__('No categories yet')"/>
            @else
                <ul class="nata-list">
                    @foreach($categories as $category)
                        <li>
                            <a href="{{ $category->webUrl() }}">
                                <span class="nata-icon">
                                    <x-ui.image :src="$category->svgUrl()" alt="" width="36" height="36"/>
                                </span>
                                {{ $category->name }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
        @if($image)
            <div class="nata-bg">
                <x-ui.image :src="$image" alt="" width="2476" height="2476"/>
            </div>
        @endif
    </div>
</x-ui.section>
