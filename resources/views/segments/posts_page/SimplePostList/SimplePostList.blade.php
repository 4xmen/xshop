<x-ui.section :data="$data" class="content">
    @include('segments.posts_page.GridPostList.inc.list', [
        'listLayout' => 'list',
        'listSidebar' => 'none',
    ])
</x-ui.section>
