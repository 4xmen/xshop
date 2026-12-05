@php($key = $data->area_name.'_'.$data->part)
@php($cards = [
    ['href' => getSetting($key.'_link1'), 'icon' => 'ri-chat-1-line', 'title' => getSetting($key.'_title1'), 'sub' => getSetting($key.'_subtitle1'), 'ltr' => false],
    ['href' => getSetting($key.'_link2'), 'icon' => 'ri-store-2-line', 'title' => getSetting($key.'_title2'), 'sub' => getSetting($key.'_subtitle2'), 'ltr' => false],
    ['href' => 'tel:'.getSetting('tel'), 'icon' => 'ri-phone-line', 'title' => getSetting('tel'), 'sub' => getSetting($key.'_subtitle3'), 'ltr' => true],
    ['href' => 'mailto:'.getSetting('email'), 'icon' => 'ri-mail-line', 'title' => getSetting('email'), 'sub' => getSetting($key.'_subtitle4'), 'ltr' => true],
])
<section class="SupporterBox live-setting" data-live="{{$key}}">
    <div class="{{gfx()['container']}}">
        <div class="spb-panel">
            <div class="spb-intro">
                <p class="spb-status">
                    <span class="spb-dot" aria-hidden="true"></span>
                    {{getSetting($key.'_title')}}
                </p>
                <div class="spb-text">
                    {!! getSetting($key.'_text') !!}
                </div>
            </div>

            {{-- Ways to reach the team --}}
            <ul class="spb-grid">
                @foreach($cards as $card)
                    @if(!empty($card['title']))
                        <li>
                            <a href="{{$card['href']}}" class="spb-card">
                                <span class="spb-icon"><i class="{{$card['icon']}}"></i></span>
                                <span class="spb-info">
                                    <strong @if($card['ltr']) dir="ltr" @endif>{{$card['title']}}</strong>
                                    @if(!empty($card['sub']))
                                        <small>{{$card['sub']}}</small>
                                    @endif
                                </span>
                                <i class="ri-arrow-right-up-line spb-arrow" aria-hidden="true"></i>
                            </a>
                        </li>
                    @endif
                @endforeach
            </ul>
        </div>
    </div>
</section>
