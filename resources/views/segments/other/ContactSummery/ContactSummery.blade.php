@php($key = $data->area_name.'_'.$data->part)
@php($image = 'upload/images/'.$data->area_name.'.'.$data->part.'.jpg')
@php($address = getSetting($key.'_address'))
@php($tel = getSetting('tel'))
@php($email = getSetting('email'))
<section class="ContactSummery live-setting" data-live="{{$key}}">
    <div class="{{gfx()['container']}}">
        <div class="csm-card @if(!file_exists(public_path($image))) is-text-only @endif">
            @if(file_exists(public_path($image)))
                <div class="csm-media">
                    <img src="{{asset($image)}}" alt="{{getSetting($key.'_title')}}" loading="lazy">
                </div>
            @endif

            <div class="csm-body">
                <h2 class="csm-title">{{getSetting($key.'_title')}}</h2>
                <div class="csm-text">
                    {!! getSetting($key.'_subtitle') !!}
                </div>

                {{-- Address, phone and email --}}
                <ul class="csm-list">
                    @if(!empty($address))
                        <li>
                            <a class="csm-row" href="{{getSetting($key.'_address_link')}}">
                                <span class="csm-icon"><i class="ri-map-pin-line"></i></span>
                                <span class="csm-info">
                                    <small>{{__("Address")}}</small>
                                    <span>{{$address}}</span>
                                </span>
                            </a>
                        </li>
                    @endif
                    @if(!empty($tel))
                        <li>
                            <a class="csm-row" href="tel:{{$tel}}">
                                <span class="csm-icon"><i class="ri-phone-line"></i></span>
                                <span class="csm-info">
                                    <small>{{__("Phone")}}</small>
                                    <span dir="ltr">{{$tel}}</span>
                                </span>
                            </a>
                        </li>
                    @endif
                    @if(!empty($email))
                        <li>
                            <a class="csm-row" href="mailto:{{$email}}">
                                <span class="csm-icon"><i class="ri-mail-line"></i></span>
                                <span class="csm-info">
                                    <small>{{__("Email")}}</small>
                                    <span dir="ltr">{{$email}}</span>
                                </span>
                            </a>
                        </li>
                    @endif
                </ul>

                @if(!empty(getSetting($key.'_btn')))
                    <a href="{{getSetting($key.'_link')}}" class="csm-btn">
                        {{getSetting($key.'_btn')}}
                        <i class="ri-arrow-right-line"></i>
                    </a>
                @endif
            </div>
        </div>
    </div>
</section>
