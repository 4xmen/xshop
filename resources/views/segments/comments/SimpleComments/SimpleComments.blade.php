@php
    $comments = $data['comments'] ?? [];
@endphp
<x-ui.section :data="$data">
    <x-ui.heading :title="__('Comments')"/>
    <div class="simple-comments__list">
        @forelse($comments as $comment)
            @include('segments.post.SimplePost.inc.comment-detail', ['comment' => $comment])
        @empty
            <x-ui.empty icon="ri-chat-3-line"/>
        @endforelse
    </div>
    <h3 class="x-title x-title--sm simple-comments__form-title">{{ __('Post your comment') }}</h3>
    @include('components.err')
    <form id="comment-form" class="safe-form" method="post">
        <div class="safe-url" data-url="{{ route('client.comment.submit') }}"></div>
        @csrf
        <input type="hidden" name="commentable_type" value="{{ $data['commentable_type'] }}">
        <input type="hidden" name="commentable_id" value="{{ $data['commentable_id'] }}">
        <input type="hidden" name="parent_id" id="parent_id">
        <div class="simple-comments__fields">
            @if(auth()->check())
                <p class="simple-comments__field simple-comments__field--full">
                    <span class="comment-as">{{ auth()->user()->name }}</span>
                </p>
            @elseif(auth('customer')->check())
                <p class="simple-comments__field simple-comments__field--full">
                    <span class="comment-as">{{ auth('customer')->user()->name }}</span>
                </p>
            @else
                <div class="simple-comments__field">
                    <label for="name">{{ __("Name") }}</label>
                    <input type="text" name="name" class="form-control" placeholder="{{ __("Name") }}" id="name" autocomplete="name">
                </div>
                <div class="simple-comments__field">
                    <label for="email">{{ __("Email") }}</label>
                    <input type="email" name="email" class="form-control" placeholder="{{ __("Email") }}" id="email" autocomplete="email">
                </div>
            @endif
            <label class="simple-comments__field simple-comments__field--full">
                <span>{{ __("Message") }}</span>
                <textarea name="message" placeholder="{{ __("Message...") }}" class="form-control" rows="3"></textarea>
            </label>
        </div>
        <div class="simple-comments__actions">
            <x-ui.button type="submit" icon="ri-send-plane-2-line">{{ __('Send') }}</x-ui.button>
        </div>
    </form>
</x-ui.section>
