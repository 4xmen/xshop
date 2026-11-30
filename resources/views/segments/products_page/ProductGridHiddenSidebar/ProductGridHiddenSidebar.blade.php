@php
    $layout = 'offcanvas';
    $invert = false;
    $drawerFilterOnly = true;
@endphp
<x-ui.section :data="$data" id="product-list-view" class="ProductGridSidebar content pg--offcanvas">
    @include('segments.products_page.ProductGridSidebar.inc.list')
</x-ui.section>
