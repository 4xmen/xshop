<div class="TopSimple live-setting" data-live="{{$data->area_name.'_'.$data->part}}">
    @php
        $email = getSetting('email');
        $tel = getSetting('tel');
        $socials = array_filter(getSettingsGroup('social_') ?? []);
    @endphp
    <div class="{{gfx()['container']}}">
        <div class="ts-bar">
            {{-- Contact --}}
            <ul class="ts-contact">
                @if($email)
                    <li>
                        <a href="mailto:{{$email}}" class="other-link ts-link" aria-label="{{__('Email')}}: {{$email}}">
                            <i class="ri-mail-line" aria-hidden="true"></i>
                            <span class="ts-email">{{$email}}</span>
                        </a>
                    </li>
                @endif
                @if($tel)
                    <li>
                        <a href="tel:{{$tel}}" class="other-link ts-link">
                            <i class="ri-phone-line" aria-hidden="true"></i>
                            <span dir="ltr">{{$tel}}</span>
                        </a>
                    </li>
                @endif
            </ul>

            {{-- Social --}}
            @if(count($socials) > 0)
                <ul class="ts-social">
                    @foreach($socials as $k => $social)
                        <li>
                            <a href="{{$social}}" aria-label="{{ucfirst($k)}}" target="_blank" rel="noopener">
                                <i class="ri-{{$k}}-line" aria-hidden="true"></i>
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
</div>
