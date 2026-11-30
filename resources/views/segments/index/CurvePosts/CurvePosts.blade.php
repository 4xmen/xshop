@php
    $key = $data->area_name . '_' . $data->part . '_group';
    $group = \App\Models\Group::find(getSetting($key) ?? 1);
    $posts = collect(getGroupPostsBySetting($key, 12));
    $title = partSetting($data, 'title');
    $thumb = imageSizeConvertValidate('post_thumb');
@endphp
<x-ui.section :data="$data" id="CurvePosts" spacing="flush" :container="false">
    <div class="curve-edge curve-edge--top" aria-hidden="true"></div>
    <div class="{{ gfx()['container'] ?? 'container' }}">
        <x-ui.heading :title="$title" align="center" :action-url="$group?->webUrl()" :action-label="__('Find more')"/>
    </div>
    @if($posts->isEmpty())
        <div class="{{ gfx()['container'] ?? 'container' }}">
            <x-ui.empty icon="ri-article-line" :message="__('No posts yet')"/>
        </div>
    @else
        <div class="curve-slider-post-container">
            <x-ui.slider :items="['xs' => 1, 'sm' => 2, 'lg' => 3, 'xl' => 5]" autoplay :interval="8000" :edge="48"
                         :label="$title">
                @foreach($posts as $post)
                    <div class="item">
                        <a class="curve-post-item" href="{{ $post->webUrl() }}">
                            <x-ui.image :src="$post->imgUrl()" :alt="$post->title" :width="$thumb[0]" :height="$thumb[1]"/>
                            <span class="curve-post-title">{{ $post->title }}</span>
                        </a>
                    </div>
                @endforeach
            </x-ui.slider>
        </div>
    @endif
    <div class="curve-edge curve-edge--bottom" aria-hidden="true"></div>
</x-ui.section>
