@php
    $preset = $preset ?? [];
    $opt = fn (string $key, $default = null) => array_key_exists($key, $preset) ? $preset[$key] : partSetting($data, $key, $default);
    $key = $data->area_name . '_' . $data->part;
    $uid = 'sh-' . $data->area_name . '-' . $data->part;
    $variant = $opt('variant', 'default');
    $variant = in_array($variant, ['default', 'centered', 'minimal', 'sidebar', 'commerce'], true) ? $variant : 'default';
    $compact = in_array($variant, ['minimal', 'sidebar'], true);
    $commerce = $variant === 'commerce';
    $sticky = (bool) $opt('sticky', true);
    $showSearch = (bool) $opt('search', true);
    $mega = (bool) $opt('mega', false);
    $icons = (bool) $opt('icons', false);
    $cartPreview = (bool) $opt('cart_preview', false);
    $logoFile = $opt('logo', 'svg') === 'png' && is_file(public_path('upload/images/logo.png')) ? 'logo.png' : 'logo.svg';
    $logo = asset('upload/images/' . $logoFile);
    $searchPanel = $showSearch && !$commerce && $variant !== 'sidebar';
    $announcement = trim(strip_tags((string) $opt('announcement', '')));
    $announcementUrl = trim((string) $opt('announcement_url', ''));
    $ctaTitle = trim((string) $opt('cta_title', ''));
    $ctaLink = $opt('cta_link', '') ?: productsUrl();
    $ctaIcon = $opt('cta_icon', '');
    $text = $opt('text', '');
    $socials = $opt('social', false) ? (getSettingsGroup('social_') ?? []) : [];
    $langs = config('app.xlang.active')
        ? \App\Models\XLang::all()->filter(fn ($lang) => $lang->tag != app()->getLocale())
        : collect();
    $signedIn = auth('customer')->check();
    $accountUrl = $signedIn ? route('client.profile') : route('client.sign-in');
    $accountLabel = $signedIn ? __('Profile') : __('Login');
    $cardCount = cardCount();
    $here = rtrim(url()->current(), '/');
    $entries = [];
    foreach (getMenuBySettingItems($key . '_menu') as $item) {
        if ($item->kind != 'direct' && $item->dest == null) {
            continue;
        }
        $dest = $item->kind == 'direct' ? null : $item->dest;
        if ($dest != null && $dest->hide) {
            continue;
        }
        $tree = $dest != null && in_array($item->menuable_type, [\App\Models\Group::class, \App\Models\Category::class], true);
        $children = $tree
            ? $dest->children()->where('hide', false)->get()->map(fn ($child) => [
                'model' => $child,
                'children' => $child->children()->where('hide', false)->get(),
            ])
            : collect();
        $popular = $mega && $tree && $children->isEmpty() ? collect($dest->published(5, 'view')) : collect();
        $latest = $mega && $tree ? collect($dest->published(5)) : collect();
        $about = $mega && $tree && (filled($dest->subtitle) || filled($dest->description));
        $url = $item->webUrl();
        $entries[] = [
            'id' => $item->id,
            'title' => $item->title,
            'icon' => $icons ? $item->icon : null,
            'url' => $url,
            'active' => filled($url) && rtrim(url($url), '/') === $here,
            'dest' => $dest,
            'children' => $children,
            'popular' => $popular,
            'latest' => $latest,
            'about' => $about,
            'sub' => $children->isNotEmpty() || $popular->isNotEmpty() || $latest->isNotEmpty() || $about,
            'wide' => $latest->isNotEmpty() || $about || $children->contains(fn ($child) => $child['children']->isNotEmpty()),
        ];
    }
@endphp
<header id="{{ $uid }}" @class([
    'SiteHeader',
    $data->part => $data->part !== 'SiteHeader',
    'SiteHeader--' . $variant,
    'is-sticky' => $sticky,
    'has-announcement' => filled($announcement),
    'live-setting',
]) data-live="{{ $key }}">
    @if(filled($announcement))
        <div class="SiteHeader__announce">
            <div class="SiteHeader__announce-inner {{ gfx()['container'] ?? 'container' }}">
                @if(filled($announcementUrl))
                    <a href="{{ $announcementUrl }}" class="SiteHeader__announce-text SiteHeader__announce-link">
                        <span>{{ $announcement }}</span>
                        <i class="ri-arrow-left-line x-flip-ltr" aria-hidden="true"></i>
                    </a>
                @else
                    <p class="SiteHeader__announce-text">{{ $announcement }}</p>
                @endif
            </div>
        </div>
    @endif
    <div class="SiteHeader__bar">
        <div class="SiteHeader__inner {{ gfx()['container'] ?? 'container' }}">
            @if($variant === 'centered')
                <div class="SiteHeader__start">
                    @if(count($socials))
                        @include('segments.menu.SiteHeader.inc.social', ['socials' => $socials])
                    @endif
                </div>
            @endif

            <a href="{{ homeUrl() }}" class="SiteHeader__logo">
                <x-ui.image :src="$logo" :alt="config('app.name')" width="40" height="40" :lazy="false"/>
            </a>

            @if($commerce && $showSearch)
                <form action="{{ route('client.search') }}" class="SiteHeader__find" role="search">
                    <input type="search" name="q" class="SiteHeader__find-field live-search" autocomplete="off"
                           placeholder="{{ __('Search products') }}..." aria-label="{{ __('Search') }}">
                    <button type="submit" class="SiteHeader__find-go" aria-label="{{ __('Search') }}">
                        <i class="ri-search-line" aria-hidden="true"></i>
                    </button>
                </form>
            @endif

            @unless($compact)
                <nav class="SiteHeader__nav" aria-label="{{ __('Main menu') }}">
                    <ul class="SiteHeader__menu">
                        @foreach($entries as $entry)
                            <li @class(['SiteHeader__item', 'has-sub' => $entry['sub'], 'is-wide' => $entry['wide']])>
                                <a href="{{ $entry['url'] }}" @class(['SiteHeader__link', 'is-active' => $entry['active']])
                                   @if($entry['active']) aria-current="page" @endif>
                                    @if(filled($entry['icon']))
                                        <i class="{{ $entry['icon'] }}" aria-hidden="true"></i>
                                    @endif
                                    <span>{{ $entry['title'] }}</span>
                                </a>
                                @if($entry['sub'])
                                    <button type="button" class="SiteHeader__caret" data-sub-toggle aria-expanded="false"
                                            aria-controls="{{ $uid }}-sub-{{ $entry['id'] }}"
                                            aria-label="{{ __('Show submenu') }}: {{ $entry['title'] }}">
                                        <i class="ri-arrow-down-s-line" aria-hidden="true"></i>
                                    </button>
                                    <div class="SiteHeader__panel" id="{{ $uid }}-sub-{{ $entry['id'] }}">
                                        <div class="SiteHeader__cols">
                                            @if($entry['children']->isNotEmpty() || $entry['popular']->isNotEmpty())
                                                <div class="SiteHeader__col">
                                                    @if($entry['wide'] && $entry['dest'])
                                                        <p class="SiteHeader__col-title">{{ $entry['dest']->name }}</p>
                                                    @endif
                                                    <ul class="SiteHeader__sub">
                                                        @foreach($entry['children'] as $child)
                                                            <li>
                                                                <a href="{{ $child['model']->webUrl() }}" @class(['SiteHeader__sub-link', 'is-head' => $child['children']->isNotEmpty()])>
                                                                    @if($icons && filled($child['model']->icon))
                                                                        <i class="{{ $child['model']->icon }}" aria-hidden="true"></i>
                                                                    @endif
                                                                    <span>{{ $child['model']->name }}</span>
                                                                </a>
                                                                @if($child['children']->isNotEmpty())
                                                                    <ul class="SiteHeader__sub SiteHeader__sub--nested">
                                                                        @foreach($child['children'] as $grand)
                                                                            <li>
                                                                                <a href="{{ $grand->webUrl() }}" class="SiteHeader__sub-link">{{ $grand->name }}</a>
                                                                            </li>
                                                                        @endforeach
                                                                    </ul>
                                                                @endif
                                                            </li>
                                                        @endforeach
                                                        @foreach($entry['popular'] as $post)
                                                            <li>
                                                                <a href="{{ $post->webUrl() }}" class="SiteHeader__sub-link">{{ \Illuminate\Support\Str::limit($post->title, 40) }}</a>
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            @endif
                                            @if($entry['latest']->isNotEmpty())
                                                <div class="SiteHeader__col">
                                                    <p class="SiteHeader__col-title">{{ __('Latest ') }} {{ $entry['dest']->name }}</p>
                                                    <ul class="SiteHeader__sub">
                                                        @foreach($entry['latest'] as $post)
                                                            <li>
                                                                <a href="{{ $post->webUrl() }}" class="SiteHeader__sub-link">{{ \Illuminate\Support\Str::limit($post->title, 40) }}</a>
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            @endif
                                            @if($entry['about'])
                                                <div class="SiteHeader__col SiteHeader__col--about">
                                                    @if(filled($entry['dest']->subtitle))
                                                        <p class="SiteHeader__col-title">{{ $entry['dest']->subtitle }}</p>
                                                    @endif
                                                    @if(filled($entry['dest']->description))
                                                        <p class="SiteHeader__about">{{ $entry['dest']->description }}</p>
                                                    @endif
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </nav>
            @endunless

            <div class="SiteHeader__actions">
                @if($searchPanel)
                    <button type="button" class="SiteHeader__icon" data-search-toggle aria-expanded="false"
                            aria-controls="{{ $uid }}-search" aria-label="{{ __('Search') }}">
                        <i class="ri-search-line" aria-hidden="true"></i>
                    </button>
                @endif
                @unless($compact)
                    <a href="{{ $accountUrl }}" @class(['SiteHeader__icon', 'SiteHeader__desk' => !$commerce]) aria-label="{{ $accountLabel }}">
                        <i class="ri-user-line" aria-hidden="true"></i>
                    </a>
                    @foreach($langs as $lang)
                        <a href="/{{ $lang->tag }}" class="SiteHeader__icon SiteHeader__desk" hreflang="{{ $lang->tag }}" lang="{{ $lang->tag }}"
                           aria-label="{{ $lang->name ?? $lang->tag }}">{{ $lang->emoji ?: strtoupper($lang->tag) }}</a>
                    @endforeach
                @endunless
                <a href="{{ route('client.card') }}" @class(['SiteHeader__icon', 'SiteHeader__cart', 'live-card-show' => $cartPreview])
                   @if($cartPreview) data-url="{{ route('client.card.items') }}" @endif aria-label="{{ __('Shopping card') }}">
                    <i class="ri-shopping-bag-2-line" aria-hidden="true"></i>
                    <span class="SiteHeader__count x-badge x-badge--solid card-count">@if($cardCount > 0){{ $cardCount }}@endif</span>
                </a>
                @if(filled($ctaTitle) && !$compact)
                    <span class="SiteHeader__cta SiteHeader__desk">
                        <x-ui.button :href="$ctaLink" size="sm" :icon="$ctaIcon ?: null">{{ $ctaTitle }}</x-ui.button>
                    </span>
                @endif
                <button type="button" class="SiteHeader__icon SiteHeader__burger" data-drawer-toggle aria-expanded="false"
                        aria-controls="{{ $uid }}-drawer" aria-label="{{ __('Open menu') }}">
                    <i class="ri-menu-line" aria-hidden="true"></i>
                </button>
            </div>
        </div>

        @if($searchPanel)
            <div class="SiteHeader__search" id="{{ $uid }}-search" data-search-panel hidden>
                <div class="{{ gfx()['container'] ?? 'container' }}">
                    <form action="{{ route('client.search') }}" class="SiteHeader__find SiteHeader__find--panel" role="search">
                        <input type="search" name="q" class="SiteHeader__find-field live-search" autocomplete="off"
                               placeholder="{{ __('Search products') }}..." aria-label="{{ __('Search') }}">
                        <button type="submit" class="SiteHeader__find-go" aria-label="{{ __('Search') }}">
                            <i class="ri-search-line" aria-hidden="true"></i>
                        </button>
                    </form>
                </div>
            </div>
        @endif
    </div>

    <div class="SiteHeader__drawer" id="{{ $uid }}-drawer" data-drawer>
        <div class="SiteHeader__backdrop" data-drawer-close></div>
        <div class="SiteHeader__sheet" data-drawer-panel aria-label="{{ __('Menu') }}" tabindex="-1">
            <div class="SiteHeader__sheet-head">
                <a href="{{ homeUrl() }}" class="SiteHeader__logo">
                    <x-ui.image :src="$logo" :alt="config('app.name')" width="40" height="40"/>
                </a>
                <button type="button" class="SiteHeader__icon SiteHeader__close" data-drawer-close aria-label="{{ __('Close menu') }}">
                    <i class="ri-close-line" aria-hidden="true"></i>
                </button>
            </div>

            @if($showSearch && !$commerce)
                <form action="{{ route('client.search') }}" class="SiteHeader__find SiteHeader__find--drawer" role="search">
                    <input type="search" name="q" class="SiteHeader__find-field" autocomplete="off"
                           placeholder="{{ __('Search products') }}..." aria-label="{{ __('Search') }}">
                    <button type="submit" class="SiteHeader__find-go" aria-label="{{ __('Search') }}">
                        <i class="ri-search-line" aria-hidden="true"></i>
                    </button>
                </form>
            @endif

            <nav aria-label="{{ __('Main menu') }}">
                <ul class="SiteHeader__tree">
                    @foreach($entries as $entry)
                        <li>
                            <div class="SiteHeader__row">
                                <a href="{{ $entry['url'] }}" @class(['SiteHeader__row-link', 'is-active' => $entry['active']])
                                   @if($entry['active']) aria-current="page" @endif>
                                    @if(filled($entry['icon']))
                                        <i class="{{ $entry['icon'] }}" aria-hidden="true"></i>
                                    @endif
                                    <span>{{ $entry['title'] }}</span>
                                </a>
                                @if($entry['children']->isNotEmpty())
                                    <button type="button" class="SiteHeader__icon SiteHeader__fold" data-sub-toggle aria-expanded="false"
                                            aria-controls="{{ $uid }}-tree-{{ $entry['id'] }}"
                                            aria-label="{{ __('Show submenu') }}: {{ $entry['title'] }}">
                                        <i class="ri-arrow-down-s-line" aria-hidden="true"></i>
                                    </button>
                                @endif
                            </div>
                            @if($entry['children']->isNotEmpty())
                                <ul class="SiteHeader__tree SiteHeader__tree--sub" id="{{ $uid }}-tree-{{ $entry['id'] }}">
                                    @foreach($entry['children'] as $child)
                                        <li>
                                            <div class="SiteHeader__row">
                                                <a href="{{ $child['model']->webUrl() }}" class="SiteHeader__row-link">{{ $child['model']->name }}</a>
                                                @if($child['children']->isNotEmpty())
                                                    <button type="button" class="SiteHeader__icon SiteHeader__fold" data-sub-toggle aria-expanded="false"
                                                            aria-controls="{{ $uid }}-tree-{{ $entry['id'] }}-{{ $child['model']->id }}"
                                                            aria-label="{{ __('Show submenu') }}: {{ $child['model']->name }}">
                                                        <i class="ri-arrow-down-s-line" aria-hidden="true"></i>
                                                    </button>
                                                @endif
                                            </div>
                                            @if($child['children']->isNotEmpty())
                                                <ul class="SiteHeader__tree SiteHeader__tree--sub" id="{{ $uid }}-tree-{{ $entry['id'] }}-{{ $child['model']->id }}">
                                                    @foreach($child['children'] as $grand)
                                                        <li>
                                                            <div class="SiteHeader__row">
                                                                <a href="{{ $grand->webUrl() }}" class="SiteHeader__row-link">{{ $grand->name }}</a>
                                                            </div>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            @endif
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </nav>

            <ul class="SiteHeader__tree SiteHeader__tree--meta">
                <li>
                    <div class="SiteHeader__row">
                        <a href="{{ $accountUrl }}" class="SiteHeader__row-link">
                            <i class="ri-user-line" aria-hidden="true"></i>
                            <span>{{ $accountLabel }}</span>
                        </a>
                    </div>
                </li>
                @if($variant === 'sidebar')
                    <li>
                        <div class="SiteHeader__row">
                            <a href="{{ route('client.card') }}" class="SiteHeader__row-link">
                                <i class="ri-shopping-bag-2-line" aria-hidden="true"></i>
                                <span>{{ __('Shopping card') }}</span>
                                <span class="SiteHeader__row-count x-badge x-badge--solid card-count">@if($cardCount > 0){{ $cardCount }}@endif</span>
                            </a>
                        </div>
                    </li>
                @endif
                @foreach($langs as $lang)
                    <li>
                        <div class="SiteHeader__row">
                            <a href="/{{ $lang->tag }}" class="SiteHeader__row-link" hreflang="{{ $lang->tag }}" lang="{{ $lang->tag }}">
                                @if(filled($lang->emoji))
                                    <span aria-hidden="true">{{ $lang->emoji }}</span>
                                @endif
                                <span>{{ $lang->name ?? $lang->tag }}</span>
                            </a>
                        </div>
                    </li>
                @endforeach
            </ul>

            @if(filled($ctaTitle))
                <div class="SiteHeader__sheet-cta">
                    <x-ui.button :href="$ctaLink" :icon="$ctaIcon ?: null" block>{{ $ctaTitle }}</x-ui.button>
                </div>
            @endif

            @if(count($socials))
                @include('segments.menu.SiteHeader.inc.social', ['socials' => $socials, 'drawer' => true])
            @endif

            @if(filled($text))
                <div class="SiteHeader__text x-prose">
                    {!! $text !!}
                </div>
            @endif
        </div>
    </div>
</header>
