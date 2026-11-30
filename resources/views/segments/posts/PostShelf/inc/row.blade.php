<article class="post-shelf__row">
    <div class="post-shelf__thumb">
        <x-ui.image :src="$post->imgUrl()" :alt="$post->title" :width="$thumb[0]" :height="$thumb[1]"/>
    </div>
    <div class="post-shelf__row-body">
        <h3 class="post-shelf__row-title">
            <a href="{{ $post->webUrl() }}">{{ $post->title }}</a>
        </h3>
        @if($post->created_at)
            <time class="post-shelf__date" datetime="{{ $post->created_at->toDateString() }}">{{ $post->created_at->ldate('Y/m/d') }}</time>
        @endif
    </div>
</article>
