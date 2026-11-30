@php
    $preset = $preset ?? [];
    $opt = fn (string $key, $default = null) => array_key_exists($key, $preset) ? $preset[$key] : partSetting($data, $key, $default);
    $layout = $opt('layout', 'grid');
    $layout = in_array($layout, ['grid', 'featured', 'list', 'slider', 'magazine', 'compact'], true) ? $layout : 'grid';
    $limit = max(1, min(24, (int) $opt('limit', 6) ?: 6));
    $limit = $layout === 'magazine' ? min($limit, 5) : $limit;
    [$groupId, $order, $dir] = array_pad(explode(',', (string) ($opt('query', '0,id,DESC') ?: '0,id,DESC')), 3, null);
    $groupId = (int) $groupId;
    $order = in_array($order, ['id', 'view', 'like', 'updated_at', 'created_at'], true) ? $order : 'id';
    $dir = strtoupper((string) $dir) === 'ASC' ? 'ASC' : 'DESC';
    $postGroup = $groupId > 0 ? \App\Models\Group::find($groupId) : null;
    $source = $postGroup ? $postGroup->posts() : ($groupId === 0 ? \App\Models\Post::query() : null);
    $posts = $source
        ? $source->with('mainGroup')->where('posts.status', 1)->orderBy('posts.' . $order, $dir)->limit($limit)->get()
        : collect();
    $title = $opt('title', '');
    $subtitle = $opt('subtitle', '');
    $linkLabel = $opt('btn', __('View all'));
    $linkUrl = filled($linkLabel) ? ($opt('url') ?: ($postGroup?->webUrl() ?? postsUrl())) : null;
    $thumb = imageSizeConvertValidate('post_thumb');
    $lead = in_array($layout, ['featured', 'magazine'], true) ? $posts->first() : null;
    $rest = $lead ? $posts->slice(1) : $posts;
    $count = $posts->count();
    $cols = $count % 3 === 0 ? 3 : ($count % 4 === 0 ? 4 : ($count <= 2 ? 2 : 3));
@endphp
<x-ui.section :data="$data" :variant="$opt('variant', 'default')" class="PostShelf PostShelf--{{ $layout }}">
    <x-ui.heading :title="$title" :subtitle="$subtitle" :action-url="$linkUrl" :action-label="$linkLabel"/>
    @if($posts->isEmpty())
        <x-ui.empty icon="ri-article-line"/>
    @elseif($layout === 'slider')
        <x-ui.slider :items="['xs' => 1, 'sm' => 2, 'lg' => 3]" :autoplay="(bool) $opt('autoplay', false)" controls :label="$title ?: __('Posts')">
            @foreach($posts as $post)
                <div class="post-shelf__slide">
                    @include('segments.posts.PostShelf.inc.card', ['post' => $post, 'thumb' => $thumb, 'isLead' => false])
                </div>
            @endforeach
        </x-ui.slider>
    @elseif($layout === 'featured')
        <div @class(['post-shelf__featured', 'post-shelf__featured--solo' => $rest->isEmpty()])>
            <article class="x-card x-card--link post-shelf__lead">
                <div class="x-card__media">
                    <x-ui.image :src="$lead->orgUrl()" :alt="$lead->title" width="1200" height="800"/>
                </div>
                <div class="x-card__body">
                    <h3 class="x-card__title">
                        <a href="{{ $lead->webUrl() }}">{{ $lead->title }}</a>
                    </h3>
                    @if(filled($lead->subtitle))
                        <p class="x-card__text">{{ $lead->subtitle }}</p>
                    @endif
                    @include('segments.posts.PostShelf.inc.meta', ['post' => $lead, 'readTime' => true])
                </div>
            </article>
            @if($rest->isNotEmpty())
                <div class="post-shelf__rows post-shelf__rows--fill">
                    @foreach($rest as $post)
                        @include('segments.posts.PostShelf.inc.row', ['post' => $post, 'thumb' => $thumb])
                    @endforeach
                </div>
            @endif
        </div>
    @elseif($layout === 'magazine')
        <div @class(['post-shelf__magazine', 'post-shelf__magazine--solo' => $rest->isEmpty()])>
            @include('segments.posts.PostShelf.inc.card', ['post' => $lead, 'thumb' => $thumb, 'isLead' => true])
            @if($rest->isNotEmpty())
                <div class="post-shelf__rows post-shelf__rows--fill">
                    @foreach($rest as $post)
                        @include('segments.posts.PostShelf.inc.row', ['post' => $post, 'thumb' => $thumb])
                    @endforeach
                </div>
            @endif
        </div>
    @elseif($layout === 'compact')
        <div class="post-shelf__compact">
            @foreach($posts as $post)
                @include('segments.posts.PostShelf.inc.row', ['post' => $post, 'thumb' => $thumb])
            @endforeach
        </div>
    @elseif($layout === 'list')
        <div class="post-shelf__rows post-shelf__rows--list">
            @foreach($posts as $post)
                @include('segments.posts.PostShelf.inc.row', ['post' => $post, 'thumb' => $thumb])
            @endforeach
        </div>
    @else
        <div class="x-grid x-grid--{{ $cols }} post-shelf__grid">
            @foreach($posts as $post)
                @include('segments.posts.PostShelf.inc.card', ['post' => $post, 'thumb' => $thumb, 'isLead' => false])
            @endforeach
        </div>
    @endif
</x-ui.section>
