<article @class(['x-card', 'x-card--link', 'post-shelf__card', 'post-shelf__card--lead' => $isLead])>
    <div class="x-card__media">
        @if($isLead)
            <x-ui.image :src="$post->orgUrl()" :alt="$post->title" width="1600" height="1000"/>
        @else
            <x-ui.image :src="$post->imgUrl()" :alt="$post->title" :width="$thumb[0]" :height="$thumb[1]"/>
        @endif
    </div>
    <div class="x-card__body">
        @include('segments.posts.PostShelf.inc.meta', ['post' => $post, 'readTime' => $isLead])
        <h3 class="x-card__title">
            <a href="{{ $post->webUrl() }}">{{ $post->title }}</a>
        </h3>
        @if(filled($post->subtitle))
            <p class="x-card__text">{{ $post->subtitle }}</p>
        @endif
        <span class="x-link post-shelf__more" aria-hidden="true">
            {{ __('Continue reading') }}
            <i class="ri-arrow-left-line x-flip-ltr"></i>
        </span>
    </div>
</article>
