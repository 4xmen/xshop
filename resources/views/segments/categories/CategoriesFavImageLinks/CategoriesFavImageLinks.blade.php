@php
    $cats = collect(getCategorySubCatsBySetting($data->area_name . '_' . $data->part . '_category', 8));
    $catTitle = partSetting($data, 'title');
@endphp
<x-ui.section :data="$data" id="CategoriesFavImageLinks" class="CategoriesGrid cat--logos">
    <x-ui.heading :title="$catTitle" align="center"/>
    @if($cats->isEmpty())
        <x-ui.empty icon="ri-folder-3-line" :message="__('No categories yet')"/>
    @else
        @include('segments.categories.CategoriesGrid.inc.logos')
    @endif
</x-ui.section>
