<section class="MeloContact live-setting" data-live="{{$data->area_name.'_'.$data->part}}">
    @php
        $key = $data->area_name.'_'.$data->part;
        $hTag = findArea($data->area_name)?->use_default ? 'h2' : 'h1';
        $group = getGroupBySetting($key);
        $pinned = $group?->posts()->where('status', 1)->where('is_pinned', 1)->first();
        $posts = $group?->posts()->where('status', 1)->where('is_pinned', 0)->orderByDesc('id')->get() ?? [];
        $socials = array_filter(getSettingsGroup('social_') ?? []);
        $me = auth('customer')->user();
    @endphp
    <div class="{{gfx()['container']}}">
        {{-- Head --}}
        <{{$hTag}} class="mc-title">{{getSetting($key.'_title')}}</{{$hTag}}>

        <div class="mc-grid">
            {{-- Info --}}
            <aside class="mc-info">
                <span class="mc-badge" aria-hidden="true"><i class="ri-mail-send-line"></i></span>
                @if($pinned == null)
                    <p class="mc-hint">{{__("You must add a pinned post to :GROUP", ['GROUP' => $group?->name])}}</p>
                @else
                    <h2 class="mc-info-title">{{$pinned->title}}</h2>
                    <div class="mc-info-body">
                        {!! $pinned->body !!}
                    </div>
                    @if(count($socials) > 0)
                        <ul class="mc-social">
                            @foreach($socials as $k => $social)
                                <li>
                                    <a href="{{$social}}" aria-label="{{ucfirst($k)}}" target="_blank" rel="noopener">
                                        <i class="ri-{{$k}}-line" aria-hidden="true"></i>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                @endif
            </aside>

            {{-- Form --}}
            <form class="safe-form mc-form" method="post">
                <input type="hidden" class="safe-url" data-url="{{route('client.send-contact')}}">
                @csrf
                @include('components.err')
                <div class="mc-fields">
                    <div class="mc-field">
                        <label for="mc-name">{{__('Name and lastname')}}</label>
                        <input name="full_name" id="mc-name" type="text" autocomplete="name"
                               class="form-control @error('full_name') is-invalid @enderror"
                               placeholder="{{__('Name and lastname')}}"
                               value="{{old('full_name', $me->name ?? null)}}">
                    </div>
                    <div class="mc-field">
                        <label for="mc-phone">{{__('Phone')}}</label>
                        <input name="phone" id="mc-phone" type="tel" autocomplete="tel"
                               class="form-control @error('phone') is-invalid @enderror"
                               placeholder="{{__('Phone')}}" value="{{old('phone', $me->mobile ?? null)}}">
                    </div>
                    <div class="mc-field">
                        <label for="mc-email">{{__('Email')}}</label>
                        <input name="email" id="mc-email" type="email" autocomplete="email"
                               class="form-control @error('email') is-invalid @enderror"
                               placeholder="{{__('Email')}}" value="{{old('email', $me->email ?? null)}}">
                    </div>
                    <div class="mc-field">
                        <label for="mc-subject">{{__('Subject')}}</label>
                        <input name="subject" id="mc-subject" type="text"
                               class="form-control @error('subject') is-invalid @enderror"
                               placeholder="{{__('Subject')}}" value="{{old('subject')}}">
                    </div>
                    <div class="mc-field mc-wide">
                        <label for="mc-body">{{__('Your message...')}}</label>
                        <textarea name="bodya" id="mc-body" rows="6"
                                  class="form-control @error('bodya') is-invalid @enderror"
                                  placeholder="{{__('Your message...')}}">{{old('bodya')}}</textarea>
                    </div>
                </div>
                <button class="mc-submit">
                    <i class="ri-send-plane-line" aria-hidden="true"></i>
                    {{__('Send')}}
                </button>
            </form>
        </div>

        {{-- Posts --}}
        @if(count($posts) > 0)
            <div class="mc-posts">
                <h2 class="mc-posts-title">{{$group->name}}</h2>
                <div class="mc-posts-grid">
                    @foreach($posts as $post)
                        <article class="mc-post">
                            <a href="{{$post->webUrl()}}" class="mc-post-img" tabindex="-1" aria-hidden="true">
                                <img src="{{$post->imgUrl()}}" alt="{{$post->title}}" loading="lazy">
                            </a>
                            <div class="mc-post-body">
                                <h3 dir="auto"><a href="{{$post->webUrl()}}">{{$post->title}}</a></h3>
                                @if($post->subtitle)
                                    <p dir="auto">{{$post->subtitle}}</p>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
