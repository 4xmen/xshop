@php
    $style = partSetting($data, 'style', 'dark');
    $style = in_array($style, ['primary', 'surface'], true) ? $style : 'dark';
    $tel = getSetting('tel');
    $email = getSetting('email');
    $cards = [
        ['href' => partSetting($data, 'link1'), 'icon' => 'ri-chat-1-line', 'title' => partSetting($data, 'title1'), 'subtitle' => partSetting($data, 'subtitle1')],
        ['href' => partSetting($data, 'link2'), 'icon' => 'ri-info-card-line', 'title' => partSetting($data, 'title2'), 'subtitle' => partSetting($data, 'subtitle2')],
        ['href' => filled($tel) ? 'tel:' . $tel : null, 'icon' => 'ri-phone-line', 'title' => $tel, 'subtitle' => partSetting($data, 'subtitle3'), 'ltr' => true],
        ['href' => filled($email) ? 'mailto:' . $email : null, 'icon' => 'ri-mail-line', 'title' => $email, 'subtitle' => partSetting($data, 'subtitle4'), 'ltr' => true],
    ];
    $cards = array_filter($cards, fn($card) => filled($card['title']));
    $status = partSetting($data, 'title');
@endphp
<x-ui.section :data="$data" spacing="tight">
    <div class="support support--{{ $style }}">
        <div class="support-left">
            @if(filled($status))
                <p class="support-status">
                    <span class="support-dot" aria-hidden="true"></span>
                    {{ $status }}
                </p>
            @endif
            <div class="support-copy">
                {!! partSetting($data, 'text') !!}
            </div>
        </div>
        @if($cards !== [])
            <ul class="support-grid">
                @foreach($cards as $card)
                    <li>
                        @php($tag = filled($card['href']) ? 'a' : 'div')
                        <{{ $tag }} @if($tag === 'a') href="{{ $card['href'] }}" @endif class="support-card">
                            <span class="support-icon" aria-hidden="true"><i class="{{ $card['icon'] }}"></i></span>
                            <span class="support-text">
                                <strong @if(!empty($card['ltr'])) dir="ltr" @endif>{{ $card['title'] }}</strong>
                                @if(filled($card['subtitle']))
                                    <span>{{ $card['subtitle'] }}</span>
                                @endif
                            </span>
                            <i class="ri-arrow-left-up-line x-flip-ltr support-arrow" aria-hidden="true"></i>
                        </{{ $tag }}>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</x-ui.section>
