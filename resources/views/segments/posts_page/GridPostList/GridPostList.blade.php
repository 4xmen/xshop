<x-ui.section :data="$data" class="content">
    @include('segments.posts_page.GridPostList.inc.list', [
        'listLayout' => partSetting($data, 'layout', 'grid'),
        'listSidebar' => partSetting($data, 'sidebar', 'none'),
    ])
</x-ui.section>
