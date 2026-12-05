@php($who = $comment->commentator())
@php($role = $who['url'] == null ? 'Guest' : ($comment->commentator_type == \App\Models\User::class ? 'Admin' : 'Customer'))
<li class="simple-single-comment" data-nosnippet>
    <article class="sc-item">
        <span class="sc-avatar" data-role="{{$role}}" aria-hidden="true">{{mb_substr(trim($who['name'] ?? '?'), 0, 1)}}</span>
        <div class="sc-body">
            <header class="sc-head">
                <strong class="sc-name" dir="auto">{{$who['name']}}</strong>
                <span class="sc-role" data-role="{{$role}}">{{__($role)}}</span>
                @if($comment->created_at)
                    <time datetime="{{$comment->created_at->toIso8601String()}}">{{$comment->created_at->ldate('Y-m-d')}}</time>
                @endif
            </header>
            <p class="sc-text" dir="auto">{{$comment->body}}</p>
            <button type="button" class="sc-reply comment-reply" data-id="{{$comment->id}}" data-name="{{$who['name']}}">
                <i class="ri-reply-line" aria-hidden="true"></i>
                {{__("Reply")}}
            </button>
        </div>
    </article>
    @if($comment->children->count() > 0)
        <ol class="sc-children">
            @foreach($comment->children as $child)
                @include('segments.comments.SimpleComments.inc.comment', ['comment' => $child])
            @endforeach
        </ol>
    @endif
</li>
