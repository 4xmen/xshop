<x-ui.section :data="$data" class="content">
    @include('segments.posts_page.GridPostList.inc.list', [
        'listLayout' => 'list',
        'listSidebar' => getSetting($data->area_name . '_' . $data->part . '_invert') ? 'end' : 'start',
        'listSidebarView' => 'segments.posts_page.SimplePostListSideBar.inc.sidebar',
    ])
</x-ui.section>
