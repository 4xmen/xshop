@php
    $titleTag = pageHeading();
@endphp
<form @if(!config('app.sms.sign')) action="{{route('client.sign-in-do')}}" @endif id="login-form" method="post"
      class="login-card">
    @csrf
    <{{ $titleTag }} class="login-title">{{ $subtitle ?? __('Sign-in') }}</{{ $titleTag }}>
    <div class="login-errors">
        @include('components.err')
    </div>
    <div id="login-content" class="login-fields">
        @if(!config('app.sms.sign'))
            <div class="login-field">
                <label for="login-email" class="form-label">{{ __('Email') }}</label>
                <input type="email" class="form-control" placeholder="{{ __('Email') }}" name="email"
                       id="login-email" autocomplete="email" value="{{ old('email') }}">
            </div>
            <div class="login-field">
                <label for="login-password" class="form-label">{{ __('Password') }}</label>
                <input type="password" class="form-control" placeholder="{{ __('Password') }}" name="password"
                       id="login-password" autocomplete="current-password">
            </div>
            <button type="submit" class="x-btn x-btn--block">
                <i class="ri-login-box-line" aria-hidden="true"></i>
                {{ __('Sign-in') }}
            </button>
        @else
            <div class="login-field">
                <label for="tel" class="form-label">{{ __('Mobile') }}</label>
                <input type="tel" maxlength="12" class="form-control text-center" inputmode="tel" autocomplete="tel"
                       id="tel" placeholder="{{ __('09xxxxxxxx') }}" dir="ltr">
            </div>
            <div class="not-send">
                <div class="login-field">
                    <label for="auth" class="form-label">{{ __('Auth code') }}</label>
                    <input type="tel" maxlength="5" minlength="5" id="auth" class="form-control text-center"
                           inputmode="numeric" autocomplete="one-time-code" placeholder="xxxxx" dir="ltr">
                </div>
                <button type="button" class="x-btn x-btn--block"
                        id="send-auth-check" data-route="{{ route('client.check-auth') }}"
                        data-profile="{{ route('client.profile') }}">
                    {{ __('Check authenticate code') }}
                </button>
            </div>
            <div class="sent">
                <button type="button" class="x-btn x-btn--outline x-btn--block"
                        id="send-auth-code" data-route="{{ route('client.send-sms') }}">
                    {{ __('Send authenticate code') }}
                </button>
            </div>
        @endif
    </div>
</form>
