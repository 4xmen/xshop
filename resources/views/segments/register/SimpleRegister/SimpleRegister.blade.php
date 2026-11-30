@php
    $titleTag = pageHeading();
@endphp
<x-ui.section :data="$data" class="content" spacing="tight">
    <div class="register-shell">
        <form action="/blah" method="post" class="safe-form register-card" id="email-register">
            @csrf
            @include('components.err')
            <input type="hidden" class="safe-url" data-url="{{route('client.sign-up-now')}}">
            <span class="register-icon" aria-hidden="true">
                <i class="ri-user-add-line"></i>
            </span>
            <{{ $titleTag }} class="register-title">{{ __('Register or Reset password') }}</{{ $titleTag }}>
            <div class="register-field">
                <label for="email" class="form-label">{{ __('Email') }}</label>
                <input type="email" id="email" required name="email" value="{{old('email')}}"
                       placeholder="{{ __('Email') }}" autocomplete="email" class="form-control">
            </div>
            <button type="submit" class="x-btn x-btn--secondary x-btn--block">
                <i class="ri-user-add-line" aria-hidden="true"></i>
                {{ __('Sign-up') }}
            </button>
        </form>
    </div>
</x-ui.section>
