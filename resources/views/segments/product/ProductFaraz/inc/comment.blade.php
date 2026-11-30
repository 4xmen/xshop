@php
    $who = $comment->commentator() ?? ['name' => $comment->name, 'url' => null];
    $role = empty($who['url'])
        ? __('Guest')
        : ($comment->commentator_type == \App\Models\User::class ? __('Admin') : __('Customer'));
@endphp
<article class="faraz-single-comment" data-nosnippet>
    <header class="faraz-comment-head">
        <strong>{{ $who['name'] ?? '' }}</strong>
        <span class="tag">{{ $role }}</span>
        <button type="button" class="comment-reply x-btn x-btn--ghost x-btn--icon x-btn--sm" data-id="{{ $comment->id }}"
                aria-label="{{ __('Reply') }}">
            <i class="ri-reply-line" aria-hidden="true"></i>
        </button>
    </header>
    <p>{{ $comment->body }}</p>
    @foreach($comment->children as $child)
        @include('segments.product.ProductFaraz.inc.comment', ['comment' => $child])
    @endforeach
</article>
