@php
    $key = $data->area_name.'_'.$data->part;
    $mapData = array_pad(explode(',', (string) getSetting($key.'_loc')), 3, '');
@endphp
<section class="OtherFooter live-setting" data-live="{{$key}}">
    <footer class="of-footer">

        {{-- Map --}}
        <div id="mapcContainer" class="of-map @if(getSetting($key.'_dark')) dark-mode @endif"></div>
        <input type="hidden" id="mapclat" value="{{$mapData[0]}}">
        <input type="hidden" id="mapclng" value="{{$mapData[1]}}">
        <input type="hidden" id="mapczoom" value="{{$mapData[2]}}">

        <div class="of-panel">
            <div class="{{gfx()['container']}}">
                <div class="of-grid">

                    {{-- About --}}
                    <div class="of-box of-about">
                        <img src="{{asset('upload/images/'.(file_exists(public_path('upload/images/logo.png')) ? 'logo.png' : 'logo.svg'))}}" class="of-logo" alt="{{config('app.name')}}">
                        <div class="of-text">
                            {!! getSetting($key.'_first') !!}
                        </div>
                    </div>

                    {{-- Contact form --}}
                    <div class="of-form" data-bs-theme="light">
                        <form class="safe-form" method="post">
                            <input type="hidden" class="safe-url" data-url="{{route('client.send-contact')}}">
                            @csrf
                            <input type="hidden" name="subject" value="{{__("Fast contact form")}}">
                            <h4 class="of-form-title">{{__("Contact us")}}</h4>
                            <div class="of-field">
                                <label for="of-name">{{__("Name")}}</label>
                                <input type="text" id="of-name" name="full_name" class="form-control" required minlength="4" autocomplete="name">
                            </div>
                            <div class="of-row">
                                <div class="of-field">
                                    <label for="of-phone">{{__("Mobile")}}</label>
                                    <input type="tel" id="of-phone" name="phone" class="form-control" required autocomplete="tel">
                                </div>
                                <div class="of-field">
                                    <label for="of-email">{{__("Email")}}</label>
                                    <input type="email" id="of-email" name="email" class="form-control" required autocomplete="email">
                                </div>
                            </div>
                            <div class="of-field">
                                <label for="of-content">{{__("Your message...")}}</label>
                                <textarea id="of-content" name="bodya" class="form-control" rows="4" required minlength="10"></textarea>
                            </div>
                            <button type="submit" class="of-submit">
                                <i class="ri-send-plane-line"></i>
                                {{__("Send")}}
                            </button>
                        </form>
                    </div>

                    {{-- Contact info and socials --}}
                    <div class="of-box">
                        <h4 class="of-title">{{getSetting($key.'_title')}}</h4>
                        <div class="of-text">
                            {!! getSetting($key.'_last') !!}
                        </div>
                        <ul class="of-social">
                            @foreach(getSettingsGroup('social_') ?? [] as $k => $social)
                                <li>
                                    <a href="{{$social}}" aria-label="{{$k}}">
                                        <i class="ri-{{$k}}-line"></i>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                {{-- Copyright --}}
                <p class="of-copy">{{getSetting('copyright')}}</p>
            </div>
        </div>
    </footer>
</section>
