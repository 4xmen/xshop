<x-ui.section :data="$data" class="content">
    @include('segments.posts_page.GridPostList.inc.list', [
        'listLayout' => 'grid',
        'listSidebar' => getSetting($data->area_name . '_' . $data->part . '_invert') ? 'end' : 'start',
        'listSidebarView' => 'segments.posts_page.GridPostListSidebar.inc.sidebar',
    ])
</x-ui.section>
