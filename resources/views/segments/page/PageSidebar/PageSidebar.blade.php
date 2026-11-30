@php
    $sidebar = getSetting($data->area_name . '_' . $data->part . '_invert') ? 'end' : 'start';
@endphp
<x-ui.section :data="$data" class="content">
    @isset($page)
        <div @class(['post-layout', 'post-layout--sidebar', 'post-layout--start' => $sidebar === 'start'])>
            <div class="post-layout__main">
                @include('segments.page.SimplePage.inc.article', ['page' => $page])
            </div>
            @include('segments.page.PageSidebar.inc.sidebar')
        </div>
    @else
        <x-ui.empty icon="ri-file-text-line"/>
    @endisset
</x-ui.section>
