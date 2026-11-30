@php
    $preset = $preset ?? [];
    $opt = fn (string $key, $default = null) => array_key_exists($key, $preset) ? $preset[$key] : partSetting($data, $key, $default);
    $layout = $opt('layout', 'columns');
    $layout = in_array($layout, ['columns', 'simple', 'minimal', 'newsletter', 'centered', 'mega'], true) ? $layout : 'columns';
    $wide = in_array($layout, ['columns', 'newsletter', 'mega'], true);
    $prefix = $data->area_name.'_'.$data->part.'_';
    $uid = 'SiteFooter-'.$data->id;

    $specs = $opt('columns');
    if (!is_array($specs)) {
        $specs = [];
        foreach (range(1, 4) as $i) {
            if (filled(partSetting($data, 'group'.$i))) {
                $specs[] = ['title' => partSetting($data, 'title'.$i), 'group' => 'group'.$i, 'limit' => 6, 'chars' => 40];
            }
        }
    }
    $cacheTag = 'SiteFooter_'.$data->part.'_'.$data->id.'_'.app()->getLocale().'_'.cacheNumber();
    $columns = [];
    foreach (array_values($specs) as $index => $spec) {
        $links = null;
        if (isset($spec['group']) || isset($spec['pages']) || isset($spec['popular'])) {
            $links = \Illuminate\Support\Facades\Cache::remember($cacheTag.'_'.$index, 90, function () use ($spec, $prefix) {
                if (isset($spec['pages'])) {
                    $items = getPagesSet($prefix.$spec['pages']);
                } elseif (isset($spec['popular'])) {
                    $items = \App\Models\Post::where('status', 1)->orderByDesc('view')->limit((int) $spec['popular'])->get();
                } else {
                    $items = getGroupPostsBySetting($prefix.$spec['group'], $spec['limit'] ?? 6);
                }
                $chars = $spec['chars'] ?? null;
                return collect($items)->map(function ($item) use ($chars) {
                    $label = $chars ? \Illuminate\Support\Str::limit($item->title, $chars) : $item->title;
                    return [
                        'url' => $item->webUrl(),
                        'label' => $label,
                        'title' => $label !== $item->title ? $item->title : null,
                    ];
                })->values()->all();
            });
        }
        $columns[] = [
            'title' => $spec['title'] ?? null,
            'links' => $links,
            'html' => $spec['html'] ?? null,
        ];
    }
    $columns = array_values(array_filter($columns, fn ($column) => !empty($column['links']) || filled($column['html'])));
    $inlineLinks = collect($columns)->pluck('links')->filter()->flatten(1)->unique('url')->take(8)->map(function ($link) {
        $full = $link['title'] ?? $link['label'];
        $label = \Illuminate\Support\Str::limit($full, 30);
        return ['url' => $link['url'], 'label' => $label, 'title' => $label !== $full ? $full : null];
    })->values()->all();

    $tel = getSetting('tel');
    $email = getSetting('email');
    $socialItems = [];
    if ($opt('social_contact', false)) {
        if (filled($tel)) {
            $socialItems[] = ['href' => 'tel:'.$tel, 'label' => __('Phone'), 'icon' => 'ri-phone-line'];
        }
        if (filled($email)) {
            $socialItems[] = ['href' => 'mailto:'.$email, 'label' => __('Email'), 'icon' => 'ri-mail-line'];
        }
    }
    if ($opt('show_social', true)) {
        foreach (getSettingsGroup('social_') ?? [] as $k => $social) {
            $socialItems[] = ['href' => $social, 'label' => ucfirst($k), 'icon' => 'ri-'.($k === 'twitter' ? 'twitter-x' : $k).'-line'];
        }
    }

    $showContact = (bool) $opt('show_contact', true);
    $contactItems = (array) $opt('contact_items', ['tel', 'email']);
    $contactList = [];
    if ($showContact && in_array('tel', $contactItems, true) && filled($tel)) {
        $contactList[] = ['href' => 'tel:'.$tel, 'label' => $tel, 'icon' => 'ri-phone-line', 'name' => __('Phone')];
    }
    if ($showContact && in_array('email', $contactItems, true) && filled($email)) {
        $contactList[] = ['href' => 'mailto:'.$email, 'label' => $email, 'icon' => 'ri-mail-line', 'name' => __('Email')];
    }
    $contactHtml = $showContact ? $opt('contact_html') : null;
    $hasContact = count($contactList) || filled($contactHtml);

    $about = $opt('about');
    $lead = $opt('lead');
    $cta = $opt('cta');
    $withImageDefaults = fn ($html, string $alt) => preg_replace_callback('/<(img)\b([^>]*)>/i', function ($m) use ($alt) {
        $extra = '';
        foreach (['width' => '120', 'height' => '120', 'alt' => $alt, 'loading' => 'lazy', 'decoding' => 'async'] as $attr => $value) {
            if (!preg_match('/\s'.$attr.'\s*=/i', $m[2])) {
                $extra .= ' '.$attr.'="'.e($value).'"';
            }
        }
        return '<'.$m[1].$extra.$m[2].'>';
    }, (string) $html);
    $badges = $opt('badges');
    $badges = filled($badges) ? $withImageDefaults($badges, __('Trust badges')) : null;
    $payments = $wide ? $opt('payments') : null;
    $payments = filled($payments) ? $withImageDefaults($payments, __('Payment badges')) : null;

    $apps = [];
    if ($wide && filled($opt('app_android'))) {
        $apps[] = ['url' => $opt('app_android'), 'icon' => 'ri-google-play-fill', 'hint' => __('Get it on'), 'name' => 'Google Play'];
    }
    if ($wide && filled($opt('app_ios'))) {
        $apps[] = ['url' => $opt('app_ios'), 'icon' => 'ri-apple-fill', 'hint' => __('Download on the'), 'name' => 'App Store'];
    }

    $newsletterUrl = trim((string) $opt('newsletter_url', ''));
    $newsletterUrl = preg_match('#^(https?://|/)#i', $newsletterUrl) ? $newsletterUrl : '';
    $newsletterHost = $newsletterUrl !== '' ? parse_url($newsletterUrl, PHP_URL_HOST) : null;
    $newsletterLocal = $newsletterUrl !== '' && ($newsletterHost === null || $newsletterHost === request()->getHost());
    $newsletterTitle = $newsletterUrl !== '' ? $opt('newsletter_title', __('Join our newsletter')) : __('Have a question?');
    $newsletterText = $newsletterUrl !== '' ? $opt('newsletter_text', __('Be the first to hear about new products and offers.')) : __('Our team is here to help you choose the right product.');

    $barLinks = $layout === 'mega' ? [
        ['url' => productsUrl(), 'label' => __('Products')],
        ['url' => postsUrl(), 'label' => __('Posts')],
        ['url' => fixUrlLang(route('client.contact')), 'label' => __('Contact us')],
    ] : [];

    $form = $wide && (bool) $opt('form', false);
    $map = $wide ? $opt('map') : null;
    $map = is_array($map) ? $map : null;
    $powered = (bool) $opt('powered', false);
    $copyright = getSetting('copyright');
    $copyright = filled($copyright) ? $copyright : '© '.date('Y').' '.config('app.name');

    $logo = is_file(public_path('upload/images/logo.png')) ? 'upload/images/logo.png' : 'upload/images/logo.svg';
    $logoSize = str_ends_with($logo, '.png') ? @getimagesize(public_path($logo)) : false;
    [$logoWidth, $logoHeight] = $logoSize ?: [120, 120];
    $showLogo = (bool) $opt('show_logo', true);

    $gridCols = count($columns) + ($layout !== 'mega' && $hasContact ? 1 : 0) + ($form ? 2 : 0);
@endphp
<x-ui.section :data="$data" as="footer" spacing="flush" class="SiteFooter SiteFooter--{{$layout}}">
    @if($layout === 'newsletter')
        <div class="SiteFooter__band">
            <div class="SiteFooter__band-copy">
                <h2 class="SiteFooter__band-title">{{$newsletterTitle}}</h2>
                @if(filled($newsletterText))
                    <p class="SiteFooter__band-text">{{$newsletterText}}</p>
                @endif
            </div>
            @if($newsletterUrl !== '')
                <form class="SiteFooter__subscribe" action="{{$newsletterUrl}}" method="post">
                    @if($newsletterLocal)
                        @csrf
                    @endif
                    <label for="{{$uid}}-newsletter" class="x-sr-only">{{__('Email address')}}</label>
                    <input type="email" id="{{$uid}}-newsletter" name="email" required maxlength="255" autocomplete="email"
                           placeholder="{{__('Email address')}}" class="SiteFooter__input">
                    <x-ui.button type="submit" class="SiteFooter__submit">{{__('Subscribe')}}</x-ui.button>
                </form>
            @else
                <div class="SiteFooter__band-action">
                    <x-ui.button :href="fixUrlLang(route('client.contact'))" iconEnd="ri-arrow-left-line x-flip-ltr">{{__('Contact us')}}</x-ui.button>
                </div>
            @endif
        </div>
    @endif
    @if($wide)
        <div class="SiteFooter__main">
            <div class="SiteFooter__grid" style="--SiteFooter-cols: {{max(1, $gridCols)}}">
                <div class="SiteFooter__brand">
                    @if($showLogo)
                        <x-ui.image :src="asset($logo)" :alt="config('app.name')" :width="$logoWidth" :height="$logoHeight" class="SiteFooter__logo"/>
                    @endif
                    @if(filled($lead))
                        <p class="SiteFooter__lead">{{$lead}}</p>
                    @endif
                    @if(filled($about))
                        <div class="SiteFooter__about">{!! $about !!}</div>
                    @endif
                    @if(is_array($cta) && filled($cta['label'] ?? null))
                        <a href="{{$cta['url'] ?? '#'}}" class="x-link SiteFooter__cta">
                            {{$cta['label']}}
                            <i class="ri-arrow-left-line x-flip-ltr" aria-hidden="true"></i>
                        </a>
                    @endif
                    @if($layout === 'mega' && $hasContact)
                        @include('segments.footer.SiteFooter.inc.contact', ['items' => $contactList, 'html' => $contactHtml])
                    @endif
                    @if(count($socialItems))
                        @include('segments.footer.SiteFooter.inc.social', ['items' => $socialItems])
                    @endif
                </div>
                @foreach($columns as $column)
                    @if(!empty($column['links']) && filled($column['title']))
                        <details class="SiteFooter__col" open>
                            <summary class="SiteFooter__summary">
                                <h2 class="SiteFooter__title">{{$column['title']}}</h2>
                                <i class="ri-arrow-down-s-line SiteFooter__chevron" aria-hidden="true"></i>
                            </summary>
                            <ul class="SiteFooter__links">
                                @foreach($column['links'] as $link)
                                    <li>
                                        <a href="{{$link['url']}}" class="SiteFooter__link" @if(filled($link['title'] ?? null)) title="{{$link['title']}}" @endif><bdi>{{$link['label']}}</bdi></a>
                                    </li>
                                @endforeach
                            </ul>
                        </details>
                    @else
                        <div class="SiteFooter__col SiteFooter__col--static">
                            @if(filled($column['title']))
                                <h2 class="SiteFooter__title">{{$column['title']}}</h2>
                            @endif
                            @if(!empty($column['links']))
                                <ul class="SiteFooter__links">
                                    @foreach($column['links'] as $link)
                                        <li>
                                            <a href="{{$link['url']}}" class="SiteFooter__link" @if(filled($link['title'] ?? null)) title="{{$link['title']}}" @endif><bdi>{{$link['label']}}</bdi></a>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                            @if(filled($column['html']))
                                <div class="SiteFooter__about">{!! $column['html'] !!}</div>
                            @endif
                        </div>
                    @endif
                @endforeach
                @if($layout !== 'mega' && $hasContact)
                    <div class="SiteFooter__col SiteFooter__col--static">
                        <h2 class="SiteFooter__title">{{$opt('contact_title', __('Contact us'))}}</h2>
                        @include('segments.footer.SiteFooter.inc.contact', ['items' => $contactList, 'html' => $contactHtml])
                    </div>
                @endif
                @if($form)
                    <div class="SiteFooter__form-wrap">
                        <form class="safe-form SiteFooter__form" method="post">
                            <input type="hidden" class="safe-url" data-url="{{route('client.send-contact')}}">
                            @csrf
                            <h2 class="SiteFooter__form-title">
                                {{__("Contact us")}}
                            </h2>
                            <div class="form-group SiteFooter__field">
                                <label for="{{$uid}}-name">{{__("Name")}}</label>
                                <input type="text" required minlength="3" maxlength="255" id="{{$uid}}-name" name="full_name" value=""
                                       autocomplete="name" class="form-control">
                            </div>
                            <div class="form-group SiteFooter__field">
                                <label for="{{$uid}}-phone">{{__("Mobile")}}</label>
                                <input type="tel" id="{{$uid}}-phone" name="phone" value="" required minlength="8" maxlength="15"
                                       autocomplete="tel" dir="ltr" class="form-control">
                            </div>
                            <input type="hidden" name="subject" value="{{__("Fast contact form")}}">
                            <div class="form-group SiteFooter__field">
                                <label for="{{$uid}}-email">{{__("Email")}}</label>
                                <input type="email" required id="{{$uid}}-email" name="email" value="" autocomplete="email"
                                       dir="ltr" class="form-control">
                            </div>
                            <div class="form-group SiteFooter__field SiteFooter__field--wide">
                                <label for="{{$uid}}-content">{{__("Your message...")}}</label>
                                <textarea name="bodya" class="form-control" id="{{$uid}}-content" rows="4" required
                                          minlength="15" maxlength="4048"></textarea>
                            </div>
                            <div class="SiteFooter__actions">
                                <x-ui.button type="submit" icon="ri-send-plane-line" class="submit-btn">
                                    {{__("Send")}}
                                </x-ui.button>
                            </div>
                        </form>
                    </div>
                @endif
            </div>
            @if($map)
                <div @class(['SiteFooter__map', 'SiteFooter__map--dark' => !empty($map['dark'])])
                     role="region" aria-label="{{__('Map')}}"
                     data-lat="{{$map['lat']}}" data-lng="{{$map['lng']}}" data-zoom="{{$map['zoom']}}"></div>
            @endif
            @if(filled($badges) || count($apps))
                <div class="SiteFooter__trust">
                    @if(filled($badges))
                        <div class="SiteFooter__badges">{!! $badges !!}</div>
                    @endif
                    @if(count($apps))
                        <ul class="SiteFooter__apps">
                            @foreach($apps as $app)
                                <li>
                                    <a href="{{$app['url']}}" class="SiteFooter__app" rel="noopener">
                                        <i class="{{$app['icon']}}" aria-hidden="true"></i>
                                        <span class="SiteFooter__app-text">
                                            <small>{{$app['hint']}}</small>
                                            <span>{{$app['name']}}</span>
                                        </span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            @endif
        </div>
    @elseif($layout === 'simple' || $layout === 'centered')
        <div class="SiteFooter__stack">
            @if($showLogo)
                <x-ui.image :src="asset($logo)" :alt="config('app.name')" :width="$logoWidth" :height="$logoHeight" class="SiteFooter__logo"/>
            @endif
            @if($layout === 'simple' && filled($about))
                <div class="SiteFooter__about">{!! $about !!}</div>
            @endif
            @if(count($inlineLinks))
                <ul class="SiteFooter__inline">
                    @foreach($inlineLinks as $link)
                        <li><a href="{{$link['url']}}" class="SiteFooter__link" @if(filled($link['title'] ?? null)) title="{{$link['title']}}" @endif><bdi>{{$link['label']}}</bdi></a></li>
                    @endforeach
                </ul>
            @endif
            @if(count($socialItems))
                @include('segments.footer.SiteFooter.inc.social', ['items' => $socialItems])
            @endif
            @if($layout === 'simple' && filled($badges))
                <div class="SiteFooter__badges">{!! $badges !!}</div>
            @endif
        </div>
    @endif
    @if($layout === 'minimal')
        <div class="SiteFooter__row">
            <p class="SiteFooter__copyright">{{$copyright}}</p>
            @if(count($inlineLinks))
                <ul class="SiteFooter__inline">
                    @foreach($inlineLinks as $link)
                        <li><a href="{{$link['url']}}" class="SiteFooter__link" @if(filled($link['title'] ?? null)) title="{{$link['title']}}" @endif><bdi>{{$link['label']}}</bdi></a></li>
                    @endforeach
                </ul>
            @endif
            @if(filled($about))
                <div class="SiteFooter__note">{!! $about !!}</div>
            @endif
            @if(count($socialItems))
                @include('segments.footer.SiteFooter.inc.social', ['items' => $socialItems])
            @endif
        </div>
    @else
        <div class="SiteFooter__bar">
            <p class="SiteFooter__copyright">{{$copyright}}</p>
            @if(count($barLinks) || filled($payments) || $powered)
                <div class="SiteFooter__bar-end">
                    @if(count($barLinks))
                        <ul class="SiteFooter__bar-links">
                            @foreach($barLinks as $link)
                                <li><a href="{{$link['url']}}">{{$link['label']}}</a></li>
                            @endforeach
                        </ul>
                    @endif
                    @if(filled($payments))
                        <div class="SiteFooter__payments">{!! $payments !!}</div>
                    @endif
                    @if($powered)
                        <p class="SiteFooter__powered">
                            <span>{{__("Powered by:")}}</span>
                            <a href="https://xstack.ir" rel="noopener">xShop</a>
                        </p>
                    @endif
                </div>
            @endif
        </div>
    @endif
</x-ui.section>
