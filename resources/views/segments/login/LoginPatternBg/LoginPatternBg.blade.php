<section id="LoginPatternBg" class="content live-setting" data-live="{{$data->area_name.'_'.$data->part}}"
         style="--lpb-pattern: url('{{asset('upload/images/'.$data->area_name.'.'.$data->part.'.png')}}')">
    @php($hTag = findArea($data->area_name)?->use_default ? 'h2' : 'h1')
    @php($sms = config('app.sms.sign'))
    <div class="{{gfx()['container']}} lpb-wrap">
        <form @if(!$sms) action="{{route('client.sign-in-do')}}" @endif id="login-form" class="lpb-card" method="post">
            @csrf
            {{-- Head --}}
            <div class="lpb-head">
                <span class="lpb-badge" aria-hidden="true">
                    <i class="{{$sms ? 'ri-smartphone-line' : 'ri-user-3-line'}}"></i>
                </span>
                <{{$hTag}} class="lpb-title">{{$subtitle ?? __('Sign in as customer')}}</{{$hTag}}>
            </div>

            <div class="lpb-alerts">
                @include('components.err')
            </div>

            {{-- Fields --}}
            <div id="login-content" class="lpb-body">
                @if(!$sms)
                    <div class="lpb-field">
                        <label for="lpb-email">{{__("Email")}}</label>
                        <div class="lpb-control">
                            <i class="ri-mail-line" aria-hidden="true"></i>
                            <input type="email" id="lpb-email" name="email" value="{{old('email')}}"
                                   placeholder="{{__("Email")}}" autocomplete="email" required>
                        </div>
                    </div>
                    <div class="lpb-field">
                        <div class="lpb-label-row">
                            <label for="lpb-password">{{__("Password")}}</label>
                            <a href="{{route('client.sign-up')}}" class="lpb-link">{{__("Forgot Your Password?")}}</a>
                        </div>
                        <div class="lpb-control">
                            <i class="ri-lock-2-line" aria-hidden="true"></i>
                            <input type="password" id="lpb-password" name="password"
                                   placeholder="{{__('Password')}}" autocomplete="current-password" required>
                            <button type="button" class="lpb-eye" aria-pressed="false"
                                    aria-label="{{__("Show")}} {{__("Password")}}" aria-controls="lpb-password">
                                <i class="ri-eye-line" aria-hidden="true"></i>
                                <i class="ri-eye-off-line" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>
                    <button class="lpb-submit">
                        {{__("Sign-in")}}
                        <i class="ri-arrow-right-line" aria-hidden="true"></i>
                    </button>
                @else
                    <div class="lpb-field">
                        <label for="tel">{{__("Mobile")}}</label>
                        <div class="lpb-control">
                            <i class="ri-smartphone-line" aria-hidden="true"></i>
                            <input type="tel" id="tel" maxlength="12" inputmode="tel" autocomplete="tel"
                                   placeholder="{{__("09xxxxxxxx")}}">
                        </div>
                    </div>
                    <div class="not-send">
                        <div class="lpb-field">
                            <label for="auth">{{__("Auth code")}}</label>
                            <div class="lpb-control">
                                <i class="ri-shield-keyhole-line" aria-hidden="true"></i>
                                <input type="tel" id="auth" class="lpb-code" maxlength="5" minlength="5" inputmode="numeric"
                                       autocomplete="one-time-code" placeholder="xxxxx">
                            </div>
                        </div>
                        <button type="button" class="lpb-submit" id="send-auth-check"
                                data-route="{{route('client.check-auth')}}" data-profile="{{route('client.profile')}}">
                            {{__("Check authenticate code")}}
                            <i class="ri-arrow-right-line" aria-hidden="true"></i>
                        </button>
                    </div>
                    <div class="sent">
                        <button type="button" class="lpb-submit" id="send-auth-code" data-route="{{route('client.send-sms')}}">
                            {{__("Send authenticate code")}}
                            <i class="ri-arrow-right-line" aria-hidden="true"></i>
                        </button>
                    </div>
                @endif
            </div>

            {{-- Footer --}}
            @if(!$sms)
                <div class="lpb-foot">
                    <a href="{{route('client.sign-up')}}" class="lpb-alt">
                        <i class="ri-user-add-line" aria-hidden="true"></i>
                        {{__("Sign-up")}}
                    </a>
                </div>
            @endif
        </form>
    </div>
</section>
