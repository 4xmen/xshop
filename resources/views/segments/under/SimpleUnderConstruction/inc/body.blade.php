@php
    $socials = array_filter(getSettingsGroup('social_') ?? [], fn ($url) => filled($url));
    $tel = getSetting('tel');
    $mail = getSetting('email');
    $desc = getSetting('desc');
    $text = getSetting($data->area_name . '_' . $data->part . '_text');
    $legacyIds = $legacyIds ?? false;
    $timestamp = $timestamp ?? null;
@endphp
<div class="under-body">
    @php($hTag = pageHeading())<{{ $hTag }} class="under-title">{{ $title ?? config('app.name') }}</{{ $hTag }}>
    @if(filled($desc))
        <p class="under-desc">{{ $desc }}</p>
    @endif
    <x-ui.image :src="asset('assets/default/under-construction.svg')" :alt="__('Under construction')"
                class="under-image" width="700" height="900" :lazy="false"/>
    @if($timestamp !== null)
        <div class="under-countdown" @if($legacyIds) id="under-countdown" @endif
             data-under-ts="{{ (int) $timestamp }}" role="timer">
            @foreach(['d' => ['udcd', __('Day(s)')], 'h' => ['uhcd', __('Hour(s)')], 'm' => ['umcd', __('Minute(s)')], 's' => ['uscd', __('Second(s)')]] as $unit => [$id, $label])
                <div class="under-unit">
                    <span class="under-num" data-unit="{{ $unit }}" data-text="{{ $label }}"
                          @if($legacyIds) id="{{ $id }}" @endif>0</span>
                    <span class="under-label">{{ $label }}</span>
                </div>
            @endforeach
        </div>
    @endif
    @if(filled($text))
        <div class="under-text x-prose">
            {!! $text !!}
        </div>
    @endif
    @if(!empty($socials) || filled($tel) || filled($mail))
        <ul class="social-list">
            @foreach($socials as $k => $social)
                <li>
                    <a href="{{ $social }}" aria-label="{{ ucfirst($k) }}" rel="noopener" target="_blank">
                        <i class="ri-{{ $k }}-line" aria-hidden="true"></i>
                    </a>
                </li>
            @endforeach
            @if(filled($tel))
                <li>
                    <a href="tel:{{ $tel }}" aria-label="{{ __('Phone') }}">
                        <i class="ri-phone-line" aria-hidden="true"></i>
                    </a>
                </li>
            @endif
            @if(filled($mail))
                <li>
                    <a href="mailto:{{ $mail }}" aria-label="{{ __('Email') }}">
                        <i class="ri-mail-line" aria-hidden="true"></i>
                    </a>
                </li>
            @endif
        </ul>
    @endif
</div>
