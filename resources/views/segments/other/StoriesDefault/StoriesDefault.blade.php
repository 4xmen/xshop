@php
    $stories = \App\Models\Story::where('status', '1')->orderBy('sort')->get();
    $title = partSetting($data, 'title');
    $link = partSetting($data, 'link');
    $timeout = max(3, min(30, (int) partSetting($data, 'timeout', 10) ?: 10));
@endphp
<section class="StoriesDefault live-setting" data-live="{{ $data->area_name . '_' . $data->part }}"
         data-like-url="{{ route('client.story.like') }}"
         data-comment-url="{{ route('client.comment.submit') }}"
         data-timeout="{{ $timeout }}">
    <div class="{{ gfx()['container'] ?? 'container' }}">
        @if(filled($title))
            <h2 class="story-default-title">
                @if(filled($link) && $link !== '#')
                    <a href="{{ $link }}">{{ $title }}</a>
                @else
                    {{ $title }}
                @endif
            </h2>
        @endif
        @if($stories->isEmpty())
            <x-ui.empty icon="ri-donut-chart-line" :message="__('No stories yet')"/>
        @else
            <ul class="story-default-list">
                @foreach($stories as $story)
                    <li class="story-default-item">
                        <button type="button" class="story-default-trigger" data-index="{{ $loop->index }}"
                                aria-haspopup="dialog" aria-label="{{ $story->title }}">
                            <x-ui.image :src="$story->imgUrl()" :alt="$story->title" width="64" height="64"/>
                        </button>
                        <span class="story-default-name" aria-hidden="true">{{ $story->title }}</span>
                    </li>
                @endforeach
            </ul>

            <div class="story-modal" id="story-modal" role="dialog" aria-modal="true"
                 aria-label="{{ filled($title) ? $title : __('Stories') }}" hidden>
                <div class="modal-content">
                    <div class="progress-container" aria-hidden="true">
                        @foreach($stories as $story)
                            <span class="progress-bar"><span class="fill"></span></span>
                        @endforeach
                    </div>
                    <ul class="slides">
                        @foreach($stories as $story)
                            <li class="slide" data-id="{{ $story->id }}">
                                @if($story->ext == 'mp4')
                                    <video src="{{ $story->url() }}" poster="{{ $story->imgUrl() }}"
                                           preload="metadata" playsinline muted></video>
                                @else
                                    <x-ui.image :src="$story->url()" :alt="$story->title" width="1080" height="1920"/>
                                @endif
                                <div class="story-footer">
                                    <div class="story-caption">
                                        <h3>{{ $story->title }}</h3>
                                        @if(filled($story->description))
                                            <p>{{ $story->description }}</p>
                                        @endif
                                    </div>
                                    <button type="button" class="like" data-id="{{ $story->id }}" aria-label="{{ __('Like') }}">
                                        <b>{{ $story->likes }}</b>
                                        <i class="ri-heart-line" aria-hidden="true"></i>
                                    </button>
                                </div>
                                <form class="comment" data-id="{{ $story->id }}">
                                    <input type="text" class="story-comment-input" placeholder="{{ __('leave comment...') }}"
                                           aria-label="{{ __('leave comment...') }}">
                                    <button type="submit" class="send-story-comment" data-id="{{ $story->id }}"
                                            aria-label="{{ __('Send') }}">
                                        <i class="ri-send-plane-line x-flip-ltr" aria-hidden="true"></i>
                                    </button>
                                </form>
                            </li>
                        @endforeach
                    </ul>
                    <button type="button" class="nav-zone prev" aria-label="{{ __('Previous') }}"></button>
                    <button type="button" class="nav-zone next" aria-label="{{ __('Next') }}"></button>
                    <button type="button" class="story-sound" aria-label="{{ __('Unmute') }}"
                            data-label-mute="{{ __('Mute') }}" data-label-unmute="{{ __('Unmute') }}" hidden>
                        <i class="ri-volume-mute-line" aria-hidden="true"></i>
                    </button>
                    <button type="button" class="close-btn" aria-label="{{ __('Close') }}">
                        <i class="ri-close-line" aria-hidden="true"></i>
                    </button>
                </div>
            </div>
        @endif
    </div>
</section>
