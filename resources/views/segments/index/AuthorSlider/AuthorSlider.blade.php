@php
    $posts = collect(getGroupPostsBySetting($data->area_name . '_' . $data->part . '_group', 10));
    $title = partSetting($data, 'title');
@endphp
<x-ui.section :data="$data">
    <x-ui.heading :title="$title"/>
    @if($posts->isEmpty())
        <x-ui.empty icon="ri-article-line" :message="__('No posts yet')"/>
    @else
        <x-ui.slider :items="['xs' => 1]" autoplay :interval="8000" controls :label="$title">
            @foreach($posts as $post)
                <div class="item">
                    <article class="author-slide">
                        <div class="author-slide__media">
                            <x-ui.image :src="$post->orgUrl()" :alt="$post->title" width="800" height="1000"/>
                        </div>
                        <div class="contents">
                            <h3 class="author-slide__title">
                                <a href="{{ $post->webUrl() }}">{{ $post->title }}</a>
                            </h3>
                            @if(filled($post->subtitle))
                                <p class="author-slide__text">{{ $post->subtitle }}</p>
                            @endif
                        </div>
                    </article>
                </div>
            @endforeach
        </x-ui.slider>
    @endif
</x-ui.section>
