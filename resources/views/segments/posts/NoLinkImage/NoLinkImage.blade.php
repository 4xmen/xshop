@php
    $posts = collect(getGroupPostsBySetting($data->area_name . '_' . $data->part . '_group', 5));
    $dark = (bool) getSetting($data->area_name . '_' . $data->part . '_dark');
@endphp
<x-ui.section :data="$data" spacing="tight" class="{{ $dark ? 'dark-mode' : '' }}">
    @if($posts->isEmpty())
        <x-ui.empty icon="ri-article-line"/>
    @else
        <ul class="x-grid x-grid--auto no-link-list">
            @foreach($posts as $post)
                <li class="no-link-item">
                    <x-ui.image :src="$post->orgUrl()" :alt="$post->title" width="64" height="64"/>
                    <div class="no-link-item__text">
                        <h3>{{ $post->title }}</h3>
                        @if(filled($post->subtitle))
                            <p>{{ $post->subtitle }}</p>
                        @endif
                    </div>
                </li>
            @endforeach
        </ul>
    @endif
</x-ui.section>
