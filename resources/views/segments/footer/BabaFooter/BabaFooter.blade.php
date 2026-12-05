@php($key = $data->area_name.'_'.$data->part)
<footer class="BabaFooter live-setting" data-live="{{$key}}">
    <div class="{{gfx()['container']}}">

        {{-- Brand and link columns --}}
        <div class="bf-top">
            <div class="bf-brand">
                <a href="{{route('client.welcome')}}" class="bf-logo">
                    <img src="{{asset('upload/images/'.(file_exists(public_path('upload/images/logo.png')) ? 'logo.png' : 'logo.svg'))}}" alt="{{config('app.name')}}">
                </a>
                @if(getSetting('tel'))
                    <a href="tel:{{getSetting('tel')}}" class="bf-tel">
                        <i class="ri-phone-line"></i>
                        <span>{{__("Contact us")}}:</span>
                        <bdi>{{getSetting('tel')}}</bdi>
                    </a>
                @endif
                <div class="bf-badges">
                    {!! getSetting($key.'_images') !!}
                </div>
            </div>
            <div class="bf-cols">
                @foreach(range(1,3) as $i)
                    <div class="bf-col">
                        <h3 class="bf-heading">
                            <button type="button" class="bf-toggle" aria-expanded="false">
                                {{getSetting($key.'_title'.$i)}}
                                <i class="ri-arrow-down-s-line"></i>
                            </button>
                        </h3>
                        <ul class="bf-links">
                            @foreach(getGroupPostsBySetting($key.'_group'.$i, 10) as $post)
                                <li>
                                    <a href="{{$post->webUrl()}}">{{$post->title}}</a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- About text --}}
        <div class="bf-text">
            {!! getSetting($key.'_text') !!}
        </div>

        {{-- Copyright and socials --}}
        <div class="bf-bottom">
            <p class="bf-copy">{{getSetting('copyright')}}</p>
            <ul class="bf-social">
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
</footer>
