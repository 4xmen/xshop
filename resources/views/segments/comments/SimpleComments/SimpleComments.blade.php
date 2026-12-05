<section class="SimpleComments live-setting" data-live="{{$data->area_name.'_'.$data->part}}">
    @php
        $comments = $data['comments'] ?? [];
        $me = auth()->check() ? auth()->user() : auth('customer')->user();
        $countAll = function ($list) use (&$countAll) {
            $n = 0;
            foreach ($list as $item) {
                $n += 1 + $countAll($item->children);
            }
            return $n;
        };
    @endphp
    <div class="{{gfx()['container']}} sc-wrap">
        {{-- List --}}
        <div class="sc-title">
            <h2>{{__("Comments")}}</h2>
            <span class="sc-count">{{$countAll($comments)}}</span>
        </div>
        @if(count($comments) > 0)
            <ol class="sc-list">
                @foreach($comments as $comment)
                    @include('segments.comments.SimpleComments.inc.comment', ['comment' => $comment])
                @endforeach
            </ol>
        @else
            <p class="sc-empty">
                <i class="ri-chat-3-line" aria-hidden="true"></i>
                {{__("There is nothing to show!")}}
            </p>
        @endif

        {{-- Form --}}
        <form id="comment-form" class="safe-form sc-form" method="post">
            <div class="safe-url" data-url="{{route('client.comment.submit')}}"></div>
            @csrf
            <input type="hidden" name="commentable_type" value="{{$data['commentable_type']}}">
            <input type="hidden" name="commentable_id" value="{{$data['commentable_id']}}">
            <input type="hidden" name="parent_id" id="parent_id">

            <h3 class="sc-form-title">{{__("Post your comment")}}</h3>
            @include('components.err')

            <div class="sc-replying" hidden>
                <i class="ri-reply-line" aria-hidden="true"></i>
                <span>{{__("Reply")}}: <strong class="sc-replying-name"></strong></span>
                <button type="button" class="sc-replying-close" aria-label="{{__("Close")}}">
                    <i class="ri-close-line" aria-hidden="true"></i>
                </button>
            </div>

            @if($me)
                <div class="sc-as">
                    <span class="sc-avatar" aria-hidden="true">{{mb_substr(trim($me->name ?? '?'), 0, 1)}}</span>
                    <strong class="comment-as">{{$me->name}}</strong>
                </div>
            @else
                <div class="sc-fields">
                    <div class="sc-field">
                        <label for="name">{{__("Name")}}</label>
                        <input type="text" name="name" class="form-control" placeholder="{{__("Name")}}" id="name"
                               value="{{old('name')}}" autocomplete="name">
                    </div>
                    <div class="sc-field">
                        <label for="email">{{__("Email")}}</label>
                        <input type="email" name="email" class="form-control" placeholder="{{__("Email")}}" id="email"
                               value="{{old('email')}}" autocomplete="email">
                    </div>
                </div>
            @endif

            <div class="sc-field">
                <label for="comment-message">{{__("Message")}}</label>
                <textarea name="message" id="comment-message" placeholder="{{__("Message...")}}" class="form-control"
                          rows="4">{{old('message')}}</textarea>
            </div>

            <div class="sc-actions">
                <button class="sc-submit">
                    <i class="ri-send-plane-2-line" aria-hidden="true"></i>
                    {{__("Send")}}
                </button>
            </div>
        </form>
    </div>
</section>
