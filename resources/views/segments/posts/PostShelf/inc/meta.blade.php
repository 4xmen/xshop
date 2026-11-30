<div class="post-shelf__meta">
    @if($post->created_at)
        <time datetime="{{ $post->created_at->toDateString() }}">{{ $post->created_at->ldate('Y/m/d') }}</time>
    @endif
    @if($post->mainGroup)
        <span>{{ $post->mainGroup->name }}</span>
    @endif
    @if($readTime && filled(trim(strip_tags((string) $post->body))))
        <span>
            <span class="x-sr-only">{{ __('Time spend') }}:</span>
            {{ $post->spendTime() }}
        </span>
    @endif
</div>
