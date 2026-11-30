@php
    $layout = 'none';
    $invert = false;
    $drawerFilterOnly = false;
@endphp
<x-ui.section :data="$data" id="product-list-view" class="ProductGridSidebar content pg--none">
    @include('segments.products_page.ProductGridSidebar.inc.list')
</x-ui.section>
