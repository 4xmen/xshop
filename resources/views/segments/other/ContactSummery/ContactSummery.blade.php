@php
    $imagePath = 'upload/images/' . $data->area_name . '.' . $data->part . '.jpg';
    $image = file_exists(public_path($imagePath)) ? asset($imagePath) : null;
    $title = partSetting($data, 'title');
    $subtitle = partSetting($data, 'subtitle');
    $address = partSetting($data, 'address');
    $addressLink = partSetting($data, 'address_link');
    $btn = partSetting($data, 'btn');
    $link = partSetting($data, 'link');
    $tel = getSetting('tel');
    $email = getSetting('email');
@endphp
<x-ui.section :data="$data" :variant="partSetting($data, 'variant', 'default')">
    <div @class(['contact-summery-intro', 'x-grid x-grid--split' => $image])>
        @if($image)
            <div class="x-media contact-summery-media">
                <x-ui.image :src="$image" :alt="$title" width="1200" height="800"/>
            </div>
        @endif
        <div class="contact-summery-text">
            @if(filled($title))
                <h2 class="x-title">{{ $title }}</h2>
            @endif
            @if(filled($subtitle))
                <div class="x-prose">{!! $subtitle !!}</div>
            @endif
        </div>
    </div>
    <div class="summery-detail">
        <h3 class="x-title x-title--sm">{{ __('Contact us') }}</h3>
        <ul class="contact-summery-list">
            @if(filled($address))
                <li>
                    <span class="x-icon" aria-hidden="true"><i class="ri-map-pin-line"></i></span>
                    @if(filled($addressLink))
                        <a href="{{ $addressLink }}">{{ $address }}</a>
                    @else
                        <span>{{ $address }}</span>
                    @endif
                </li>
            @endif
            @if(filled($tel))
                <li>
                    <span class="x-icon" aria-hidden="true"><i class="ri-phone-line"></i></span>
                    <a href="tel:{{ $tel }}" dir="ltr">{{ $tel }}</a>
                </li>
            @endif
            @if(filled($email))
                <li>
                    <span class="x-icon" aria-hidden="true"><i class="ri-mail-line"></i></span>
                    <a href="mailto:{{ $email }}" dir="ltr">{{ $email }}</a>
                </li>
            @endif
        </ul>
        @if(filled($btn))
            <x-ui.button :href="filled($link) ? $link : '/'" class="contact-summery-btn" icon-end="ri-arrow-left-line x-flip-ltr">
                {{ $btn }}
            </x-ui.button>
        @endif
    </div>
</x-ui.section>
