@php
    $group = getGroupBySetting($data->area_name . '_' . $data->part);
    $pinned = $group?->posts()->where('status', 1)->where('is_pinned', 1)->first();
    $posts = $group ? $group->posts()->where('status', 1)->where('is_pinned', 0)->orderByDesc('id')->get() : collect();
    $socials = array_filter(getSettingsGroup('social_') ?? [], fn ($url) => filled($url));
    $title = partSetting($data, 'title', __('Contact us'));
    $level = 1;
    $thumb = imageSizeConvertValidate('post_thumb');
    $customer = auth('customer')->user();
@endphp
<x-ui.section :data="$data" class="content" spacing="tight">
    @if(filled($title))
        <x-ui.heading :title="$title" :level="$level" align="center"/>
    @endif

    <div class="melo-layout">
        <div class="pin-box">
            <i class="ri-mail-add-line icon" aria-hidden="true"></i>
            @if($pinned)
                <h3 class="melo-pin-title">{{ $pinned->title }}</h3>
                <div class="melo-pin-body">
                    {!! $pinned->body !!}
                </div>
                @if(!empty($socials))
                    <ul class="social">
                        @foreach($socials as $k => $social)
                            <li>
                                <a href="{{ $social }}" aria-label="{{ ucfirst($k) }}" rel="noopener" target="_blank">
                                    <i class="ri-{{ $k }}-line" aria-hidden="true"></i>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            @else
                <x-ui.empty icon="ri-pushpin-line"
                            :message="__('You must add a pinned post to :GROUP', ['GROUP' => $group?->name])"/>
            @endif
        </div>

        <div class="melo-form-wrap">
            @include('components.err')
            <form class="safe-form melo-form" method="post">
                <input type="hidden" class="safe-url" data-url="{{route('client.send-contact')}}">
                @csrf
                <div class="melo-fields">
                    <div class="melo-field">
                        <label for="melo-full-name" class="form-label">{{ __('Name and lastname') }}</label>
                        <input name="full_name" id="melo-full-name" type="text" autocomplete="name"
                               class="form-control @error('full_name') is-invalid @enderror"
                               placeholder="{{ __('Name and lastname') }}"
                               value="{{ old('full_name', $customer->name ?? null) }}"/>
                    </div>
                    <div class="melo-field">
                        <label for="melo-phone" class="form-label">{{ __('Phone') }}</label>
                        <input name="phone" id="melo-phone" type="tel" autocomplete="tel" dir="ltr"
                               class="form-control @error('phone') is-invalid @enderror"
                               placeholder="{{ __('Phone') }}"
                               value="{{ old('phone', $customer->mobile ?? null) }}"/>
                    </div>
                    <div class="melo-field">
                        <label for="melo-email" class="form-label">{{ __('Email') }}</label>
                        <input name="email" id="melo-email" type="email" autocomplete="email"
                               class="form-control @error('email') is-invalid @enderror"
                               placeholder="{{ __('Email') }}"
                               value="{{ old('email', $customer->email ?? null) }}"/>
                    </div>
                    <div class="melo-field">
                        <label for="melo-subject" class="form-label">{{ __('Subject') }}</label>
                        <input name="subject" id="melo-subject" type="text"
                               class="form-control @error('subject') is-invalid @enderror"
                               placeholder="{{ __('Subject') }}"
                               value="{{ old('subject') }}"/>
                    </div>
                    <div class="melo-field melo-field--full">
                        <label for="melo-body" class="form-label">{{ __('Your message...') }}</label>
                        <textarea name="bodya" id="melo-body" rows="6"
                                  class="form-control @error('bodya') is-invalid @enderror"
                                  placeholder="{{ __('Question/Message') }}">{{ old('bodya') }}</textarea>
                    </div>
                </div>
                <button type="submit" class="x-btn x-btn--block">
                    <i class="ri-send-plane-line" aria-hidden="true"></i>
                    {{ __('Send') }}
                </button>
            </form>
        </div>
    </div>

    @if($posts->isNotEmpty())
        <div class="melo-posts">
            @foreach($posts as $post)
                <article class="melo-post">
                    <a href="{{ $post->webUrl() }}" class="melo-post__media" tabindex="-1" aria-hidden="true">
                        <x-ui.image :src="$post->imgUrl()" :alt="$post->title" :width="$thumb[0]" :height="$thumb[1]"/>
                    </a>
                    <div class="melo-post__body">
                        <h3><a href="{{ $post->webUrl() }}">{{ $post->title }}</a></h3>
                        @if(filled($post->subtitle))
                            <p>{{ $post->subtitle }}</p>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</x-ui.section>
