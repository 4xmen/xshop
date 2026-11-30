@php
    $layout = partSetting($data, 'layout', 'sidebar');
    if (!in_array($layout, ['sidebar', 'offcanvas', 'none'])) {
        $layout = 'sidebar';
    }
    $invert = (bool) partSetting($data, 'invert', false);
@endphp
<x-ui.section :data="$data" id="product-list-view" @class(['content', 'pg--' . $layout, 'pg--invert' => $invert])>
    @include('segments.products_page.ProductGridSidebar.inc.list')
</x-ui.section>
