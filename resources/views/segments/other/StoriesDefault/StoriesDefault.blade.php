@php($key = $data->area_name.'_'.$data->part)
@php($stories = \App\Models\Story::where('status', '1')->orderBy('sort')->get())
<section class="StoriesDefault live-setting" data-live="{{$key}}">
    <div class="{{gfx()['container']}}">
        <a href="{{getSetting($key.'_link')}}" class="sty-title">
            {{getSetting($key.'_title')}}
        </a>
        <input type="hidden" id="like-url" value="{{route('client.story.like')}}">
        <input type="hidden" id="story-comment-url" value="{{route('client.comment.submit')}}">
        <input type="hidden" id="def-story-timeout" value="{{getSetting($key.'_timeout')}}">

        {{-- Story rings --}}
        <ul class="story-default-list">
            @foreach($stories as $story)
                <li>
                    <button type="button" class="story-default-item" aria-haspopup="dialog">
                        <span class="sty-ring"><img src="{{$story->imgUrl()}}" alt="" loading="lazy"></span>
                        <span class="sty-name">{{$story->title}}</span>
                    </button>
                </li>
            @endforeach
        </ul>

        {{-- Full screen viewer --}}
        <div id="story-modal" role="dialog" aria-modal="true" aria-label="{{getSetting($key.'_title')}}" hidden>
            <div class="modal-content">
                <div class="sty-progress" aria-hidden="true">
                    @foreach($stories as $story)
                        <span class="sty-bar"><span class="sty-fill"></span></span>
                    @endforeach
                </div>
                <button type="button" class="sty-close" aria-label="{{__("Close")}}">
                    <i class="ri-close-line"></i>
                </button>

                <ul class="slides">
                    @foreach($stories as $story)
                        <li class="slide" style="--sty-bg: url('{{$story->imgUrl()}}')">
                            <div class="sty-media">
                                @if($story->ext == 'mp4')
                                    <video src="{{$story->url()}}" playsinline preload="metadata"></video>
                                @else
                                    <img src="{{$story->url()}}" alt="{{$story->title}}" loading="lazy">
                                @endif
                            </div>

                            <div class="story-header">
                                <h3>{{$story->title}}</h3>
                                @if(!empty($story->description))
                                    <p>{{$story->description}}</p>
                                @endif
                            </div>

                            <div class="story-footer">
                                <form class="comment">
                                    <input type="text" placeholder="{{__("leave comment...")}}"
                                           aria-label="{{__("leave comment...")}}">
                                    <button class="send-story-comment" type="submit" data-id="{{$story->id}}"
                                            aria-label="{{__("Send")}}">
                                        <i class="ri-send-plane-line"></i>
                                    </button>
                                </form>
                                <button type="button" class="like" data-id="{{$story->id}}" aria-label="{{__("Like")}}">
                                    <i class="ri-heart-line"></i>
                                    <b>{{$story->likes}}</b>
                                </button>
                            </div>
                        </li>
                    @endforeach
                </ul>

                <button type="button" class="nav-zone prev" aria-label="{{__("Previous")}}"></button>
                <button type="button" class="nav-zone next" aria-label="{{__("Next")}}"></button>
            </div>
        </div>
    </div>
</section>
