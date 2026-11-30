@php
    $subCats = isset($category) ? $category->parallelCategories() : collect();
    $subTitle = partSetting($data, 'title');
@endphp
<x-ui.section :data="$data" @class(['SubCategoriesGrid', 'sub-cats--empty' => $subCats->isEmpty()]) :spacing="$subCats->isEmpty() ? 'flush' : null">
    @include('segments.category.SubCategoriesGrid.inc.grid')
</x-ui.section>
