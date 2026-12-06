<section class="TimerUnderConstruction live-setting" data-live="{{$data->area_name.'_'.$data->part}}">
    @php
        $key = $data->area_name.'_'.$data->part;
        $desc = getSetting('desc');
        $text = getSetting($key.'_text');
        $socials = array_filter(getSettingsGroup('social_') ?? []);
        $tel = getSetting('tel');
        $email = getSetting('email');
    @endphp
    <div class="uc-card">
        {{-- Head --}}
        <h1 class="uc-title">{{$title}}</h1>
        @if($desc)
            <p class="uc-lead">{{$desc}}</p>
        @endif

        {{-- Illustration --}}
        <div class="uc-art">
            <img src="{{asset('assets/default/under-construction.svg')}}" alt="" width="320" height="320">
        </div>

        {{-- Countdown --}}
        <div id="under-countdown" class="uc-countdown" role="timer" aria-live="off">
            @foreach(['udcd' => __('Day(s)'), 'uhcd' => __('Hour(s)'), 'umcd' => __('Minute(s)'), 'uscd' => __('Second(s)')] as $id => $unit)
                <div class="uc-tile">
                    <span id="{{$id}}" class="uc-num">00</span>
                    <span class="uc-unit">{{$unit}}</span>
                </div>
            @endforeach
        </div>

        {{-- Message --}}
        @if($text)
            <div class="uc-text">{!! $text !!}</div>
        @endif

        {{-- Contact --}}
        <ul class="uc-social">
            @foreach($socials as $k => $social)
                <li>
                    <a href="{{$social}}" aria-label="{{ucfirst($k)}}" target="_blank" rel="noopener">
                        <i class="ri-{{$k}}-line" aria-hidden="true"></i>
                    </a>
                </li>
            @endforeach
            @if($tel)
                <li>
                    <a href="tel:{{$tel}}" aria-label="{{__('Phone')}}">
                        <i class="ri-phone-line" aria-hidden="true"></i>
                    </a>
                </li>
            @endif
            @if($email)
                <li>
                    <a href="mailto:{{$email}}" aria-label="{{__('Email')}}">
                        <i class="ri-mail-line" aria-hidden="true"></i>
                    </a>
                </li>
            @endif
        </ul>
    </div>
    <input type="hidden" id="under-count-down-time-timestamp" value="{{getSetting($key.'_date')}}">
</section>
