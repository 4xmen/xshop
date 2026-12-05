<div id="FarhadSocial" class="fari">
    <div class="fari-list" id="fari-collapse">
        @if(getSetting('tel'))
            <a href="tel:{{getSetting('tel')}}" style="--i:0" aria-label="{{__("Phone")}}" title="{{__("Phone")}}">
                <i class="ri-phone-line"></i>
            </a>
        @endif
        @foreach(getSettingsGroup('social_') ?? [] as $k => $social)
            <a href="{{$social}}" style="--i:{{$loop->iteration}}" aria-label="{{ucfirst($k)}}" title="{{ucfirst($k)}}">
                <i class="ri-{{$k}}-line"></i>
            </a>
        @endforeach
    </div>
    <button type="button" class="fari-btn" id="fari-btn" aria-expanded="false" aria-controls="fari-collapse"
            aria-label="{{__("Contact us")}}">
        <i class="ri-customer-service-2-fill"></i>
        <i class="ri-close-line"></i>
    </button>
</div>
