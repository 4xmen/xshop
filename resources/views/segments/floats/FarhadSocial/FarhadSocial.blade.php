@php
    $layout = partSetting($data, 'layout', 'dial');
    $tel = getSetting('tel');
    $socials = getSettingsGroup('social_') ?? [];
@endphp
<div id="FarhadSocial" @class(['FarhadSocial', 'live-setting', 'FarhadSocial--bar' => $layout === 'bar'])
     data-live="{{$data->area_name.'_'.$data->part}}">
    <button type="button" id="fari-btn" class="FarhadSocial__toggle" aria-expanded="false"
            aria-controls="fari-collapse" aria-label="{{__('Contact us')}}">
        <i class="ri-customer-service-2-fill" aria-hidden="true"></i>
    </button>
    <div id="fari-collapse" class="FarhadSocial__list">
        @if(filled($tel))
            <a href="tel:{{$tel}}" class="FarhadSocial__link" aria-label="{{__('Phone')}}"
               data-bs-toggle="tooltip" data-bs-placement="auto" data-bs-custom-class="custom-tooltip"
               data-bs-title="{{__('Phone')}}">
                <i class="ri-phone-line" aria-hidden="true"></i>
            </a>
        @endif
        @foreach($socials as $k => $social)
            <a href="{{$social}}" class="FarhadSocial__link" aria-label="{{ucfirst($k)}}"
               data-bs-toggle="tooltip" data-bs-placement="auto" data-bs-custom-class="custom-tooltip"
               data-bs-title="{{ucfirst($k)}}">
                <i class="ri-{{$k}}-line" aria-hidden="true"></i>
            </a>
        @endforeach
    </div>
</div>
