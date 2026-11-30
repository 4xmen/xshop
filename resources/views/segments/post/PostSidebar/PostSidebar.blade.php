@php
    $sidebar = getSetting($data->area_name . '_' . $data->part . '_invert') ? 'end' : 'start';
@endphp
<x-ui.section :data="$data" class="content">
    @isset($post)
        <div @class(['post-layout', 'post-layout--sidebar', 'post-layout--start' => $sidebar === 'start'])>
            <div class="post-layout__main">
                @include('segments.post.SimplePost.inc.article', ['post' => $post])
            </div>
            @include('segments.post.PostSidebar.inc.sidebar')
        </div>
    @else
        <x-ui.empty icon="ri-article-line"/>
    @endisset
</x-ui.section>
