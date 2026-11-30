@php
    $sidebar = partSetting($data, 'sidebar', 'none');
    $sidebar = in_array($sidebar, ['start', 'end'], true) ? $sidebar : 'none';
@endphp
<x-ui.section :data="$data" class="content">
    @isset($page)
        <div @class(['post-layout', 'post-layout--sidebar' => $sidebar !== 'none', 'post-layout--start' => $sidebar === 'start'])>
            <div class="post-layout__main">
                @include('segments.page.SimplePage.inc.article', ['page' => $page])
            </div>
            @if($sidebar !== 'none')
                @include('segments.post.SimplePost.inc.sidebar')
            @endif
        </div>
    @else
        <x-ui.empty icon="ri-file-text-line"/>
    @endisset
</x-ui.section>
