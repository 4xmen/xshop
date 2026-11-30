@php
    $email = getSetting('email');
    $tel = getSetting('tel');
    $socials = getSettingsGroup('social_') ?? [];
@endphp
<div class="TopSimple live-setting" data-live="{{ $data->area_name . '_' . $data->part }}">
    <div class="TopSimple__inner {{ gfx()['container'] }}">
        <div class="TopSimple__contacts">
            @if(filled($email))
                <a href="mailto:{{ $email }}" class="TopSimple__contact other-link">
                    <i class="ri-mail-line" aria-hidden="true"></i>
                    <span>{{ $email }}</span>
                </a>
            @endif
            @if(filled($tel))
                <a href="tel:{{ $tel }}" class="TopSimple__contact other-link" dir="ltr">
                    <i class="ri-phone-line" aria-hidden="true"></i>
                    <span>{{ $tel }}</span>
                </a>
            @endif
        </div>
        @if(count($socials))
            <ul class="TopSimple__social">
                @foreach($socials as $k => $social)
                    <li>
                        <a href="{{ $social }}" class="TopSimple__icon" aria-label="{{ ucfirst($k) }}" rel="noopener">
                            <i class="ri-{{ $k }}-line" aria-hidden="true"></i>
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</div>
