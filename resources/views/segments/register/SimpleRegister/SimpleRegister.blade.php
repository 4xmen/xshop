<section class="SimpleRegister live-setting" data-live="{{$data->area_name.'_'.$data->part}}">
    @php($hTag = findArea($data->area_name)?->use_default ? 'h2' : 'h1')
    <div class="{{gfx()['container']}} sr-wrap">
        <form action="/blah" method="post" class="safe-form sr-card" id="email-register">
            @csrf
            <input type="hidden" class="safe-url" data-url="{{route('client.sign-up-now')}}">
            {{-- Head --}}
            <div class="sr-head">
                <span class="sr-badge" aria-hidden="true"><i class="ri-user-add-line"></i></span>
                <{{$hTag}} class="sr-title">{{__("Register or Reset password")}}</{{$hTag}}>
            </div>

            <div class="sr-alerts">
                @include('components.err')
            </div>

            {{-- Field --}}
            <div class="sr-field">
                <label for="email">{{__("Email")}}</label>
                <div class="sr-control">
                    <i class="ri-mail-line" aria-hidden="true"></i>
                    <input type="email" id="email" name="email" value="{{old('email')}}" required
                           placeholder="{{__("Email")}}" autocomplete="email">
                </div>
            </div>

            <button class="sr-submit">
                {{__("Sign-up")}}
                <i class="ri-arrow-right-line" aria-hidden="true"></i>
            </button>

            {{-- Footer --}}
            <div class="sr-foot">
                <a href="{{route('client.sign-in')}}" class="sr-alt">
                    <i class="ri-login-box-line" aria-hidden="true"></i>
                    {{__("Sign-in")}}
                </a>
            </div>
        </form>
    </div>
</section>
