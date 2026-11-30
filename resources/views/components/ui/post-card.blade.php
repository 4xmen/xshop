@props([
    'post',
    'excerpt' => true,
    'ratio' => '16 / 10',
    'level' => 3,
])
<article {{ $attributes->class(['x-card', 'x-card--link', 'x-post-card']) }}>
    <div class="x-card__media" style="--x-ratio: {{ $ratio }}">
        <x-ui.image :src="$post->imgUrl()" :alt="$post->title" width="600" height="375"/>
    </div>
    <div class="x-card__body">
        <h{{ $level }} class="x-card__title">
            <a href="{{ $post->webUrl() }}">{{ $post->title }}</a>
        </h{{ $level }}>
        @if($excerpt && filled($post->subtitle))
            <p class="x-card__text">{{ $post->subtitle }}</p>
        @endif
        <div class="x-card__meta">
            <span><i class="ri-calendar-line" aria-hidden="true"></i> {{ $post->created_at?->ldate('Y/m/d') }}</span>
            @if($post->mainGroup)
                <span><i class="ri-folder-line" aria-hidden="true"></i> {{ $post->mainGroup->name }}</span>
            @endif
        </div>
        {{ $slot }}
    </div>
</article>
