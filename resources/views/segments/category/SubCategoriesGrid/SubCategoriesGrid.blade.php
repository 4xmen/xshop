@php
    $source = partSetting($data, 'source', 'children');
    $subCats = collect();
    if (isset($category)) {
        $subCats = $source === 'parallel' ? $category->parallelCategories() : $category->children()->where('hide', 0)->get();
    }
    $subTitle = partSetting($data, 'title', __('Sub categories'));
@endphp
<x-ui.section :data="$data" @class(['content', 'sub-cats--empty' => $subCats->isEmpty()]) :spacing="$subCats->isEmpty() ? 'flush' : null">
    @include('segments.category.SubCategoriesGrid.inc.grid')
</x-ui.section>
