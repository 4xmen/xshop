@php
    $commentator = $comment->commentator();
    if (($commentator['url'] ?? null) == null) {
        $commentRole = __('Guest');
    } elseif ($comment->commentator_type == \App\Models\User::class) {
        $commentRole = __('Admin');
    } else {
        $commentRole = __('Customer');
    }
@endphp
<article class="simple-single-comment" data-nosnippet>
    <header class="simple-comment__head">
        <span class="simple-comment__author">{{ $commentator['name'] ?? '' }}</span>
        <span class="tag x-badge">{{ $commentRole }}</span>
        @if($comment->created_at)
            <time class="simple-comment__date" datetime="{{ $comment->created_at->toAtomString() }}">{{ $comment->created_at->ldate('Y/m/d') }}</time>
        @endif
        <button type="button" class="comment-reply x-btn x-btn--ghost x-btn--sm x-btn--icon" data-id="{{ $comment->id }}"
                aria-label="{{ __('Reply') }}">
            <i class="ri-reply-line" aria-hidden="true"></i>
        </button>
    </header>
    <p class="simple-comment__body">{{ $comment->body }}</p>
    @if($comment->children->count() > 0)
        <div class="simple-comment__children">
            @foreach($comment->children as $childComment)
                @include('segments.post.SimplePost.inc.comment-detail', ['comment' => $childComment])
            @endforeach
        </div>
    @endif
</article>
