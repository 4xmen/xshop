@php
    $key = $data->area_name.'_'.$data->part;
    $bg = 'upload/images/'.$data->area_name.'.'.$data->part.'.jpg';
@endphp
<section class="UnrealFooter live-setting" data-live="{{$key}}">
    <footer class="{{gfx()['container']}}">
        <div class="uf-card">

            {{-- Brand panel over the photo --}}
            <div class="uf-about" @if(file_exists(public_path($bg))) style="--uf-image:url('{{asset($bg)}}')" @endif>
                <div class="uf-brand">
                    <img src="{{asset('upload/images/'.(file_exists(public_path('upload/images/logo.png')) ? 'logo.png' : 'logo.svg'))}}" alt="">
                    <span>{{config('app.name')}}</span>
                </div>
                <h4 class="uf-subtitle">{{getSetting('subtitle')}}</h4>
                <div class="uf-text">
                    {!! getSetting($key.'_text') !!}
                </div>
            </div>

            <div class="uf-info">

                {{-- Quick contact, socials and main link --}}
                <div class="uf-top">
                    <ul class="uf-social">
                        @if(getSetting('tel'))
                            <li>
                                <a href="tel:{{getSetting('tel')}}" aria-label="{{__("Phone")}}">
                                    <i class="ri-phone-line"></i>
                                </a>
                            </li>
                        @endif
                        @if(getSetting('email'))
                            <li>
                                <a href="mailto:{{getSetting('email')}}" aria-label="{{__("Email")}}">
                                    <i class="ri-mail-open-line"></i>
                                </a>
                            </li>
                        @endif
                        @foreach(getSettingsGroup('social_') ?? [] as $k => $social)
                            <li>
                                <a href="{{$social}}" aria-label="{{$k}}">
                                    <i class="ri-{{$k}}-line"></i>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                    @if(getSetting($key.'_main_title'))
                        <a href="{{getSetting($key.'_main_link')}}" class="uf-main">
                            {{getSetting($key.'_main_title')}}
                            <i class="ri-arrow-right-line"></i>
                        </a>
                    @endif
                </div>

                {{-- Link columns --}}
                <div class="uf-cols">
                    <div class="uf-col">
                        <h6 class="uf-heading">{{__("Most visits")}}</h6>
                        <ul class="uf-links">
                            @foreach(\App\Models\Post::where('status', 1)->orderByDesc('view')->limit(5)->get() as $post)
                                <li><a href="{{$post->webUrl()}}">{{$post->title}}</a></li>
                            @endforeach
                        </ul>
                    </div>
                    @php($pages = getPagesSet($key.'_pages'))
                    @if(count($pages) > 0)
                        <div class="uf-col">
                            <h6 class="uf-heading">{{getSetting($key.'_sub_title')}}</h6>
                            <ul class="uf-links">
                                @foreach($pages as $page)
                                    <li><a href="{{$page->webUrl()}}">{{$page->title}}</a></li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <div class="uf-col">
                        <h6 class="uf-heading">{{__("Contact us")}}</h6>
                        <ul class="uf-contact">
                            @if(getSetting('tel'))
                                <li>
                                    <i class="ri-phone-line"></i>
                                    <a href="tel:{{getSetting('tel')}}"><bdi>{{getSetting('tel')}}</bdi></a>
                                </li>
                            @endif
                            @if(getSetting('email'))
                                <li>
                                    <i class="ri-mail-open-line"></i>
                                    <a href="mailto:{{getSetting('email')}}">{{getSetting('email')}}</a>
                                </li>
                            @endif
                        </ul>
                        <div class="uf-extra">
                            {!! getSetting($key.'_contact') !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Copyright --}}
        <div class="uf-bottom">
            <p>{{getSetting('copyright')}}</p>
            <p>
                {{__("Powered by:")}}
                <a href="https://github.com/4xmen/xshop" target="_blank" rel="noopener">{{__("xShop")}}</a>
            </p>
        </div>
    </footer>
</section>
