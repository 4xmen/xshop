@php
    $preset = $preset ?? [];
    $opt = fn (string $key, $default = null) => array_key_exists($key, $preset) ? $preset[$key] : partSetting($data, $key, $default);
    $source = $opt('source', 'latest');
    $layout = $opt('layout', 'grid');
    $layout = in_array($layout, ['grid', 'scroller', 'slider', 'tabs', 'promo'], true) ? $layout : 'grid';
    $variant = $opt('variant', 'default') === 'surface' ? 'surface' : 'default';
    $limit = (int) $opt('limit', 8);
    $limit = $limit > 0 ? min($limit, 48) : 8;
    $columns = (int) $opt('columns', 4) === 5 ? 5 : 4;
    $title = $opt('title', __('Products'));
    $subtitle = $opt('subtitle');
    $uid = 'shelf-' . ($data->id ?? \Illuminate\Support\Str::random(6));
    $orders = [
        'latest' => ['id', 'DESC'],
        'category' => ['id', 'DESC'],
        'discounted' => ['id', 'DESC'],
        'popular' => ['view', 'DESC'],
        'bestselling' => ['sell', 'DESC'],
        'rated' => ['average_rating', 'DESC'],
    ];
    $sortable = ['id', 'view', 'sell', 'average_rating', 'price', 'stock_quantity', 'updated_at', 'created_at'];
    $category = $source === 'category' && filled($opt('category')) ? \App\Models\Category::find((int) $opt('category')) : null;
    $fetch = function (string $from, bool $custom = false) use ($opt, $orders, $sortable, $category, $limit) {
        [$order, $dir] = $orders[$from] ?? $orders['latest'];
        if ($custom) {
            $order = in_array($opt('order'), $sortable, true) ? $opt('order') : $order;
            $dir = strtoupper((string) $opt('dir', $dir)) === 'ASC' ? 'ASC' : 'DESC';
        }
        $query = $from === 'category' && $category ? $category->products() : \App\Models\Product::query();
        $query->where('products.status', 1);
        if ($from === 'discounted') {
            $query->where('products.stock_quantity', '>', 0)
                ->where('products.stock_status', 'IN_STOCK')
                ->whereHas('discounts', fn ($q) => $q->where(fn ($w) => $w->where('expire', '>=', date('Y-m-d'))->orWhereNull('expire')));
        }
        $from === 'random' ? $query->inRandomOrder() : $query->orderBy('products.' . $order, $dir);
        return $query->with(['media', 'category', 'quantities', 'activeDiscounts'])->limit($limit)->get();
    };
    $tabs = [];
    if ($layout === 'tabs') {
        $tabSources = [
            'latest' => [__('Newest'), true],
            'discounted' => [__('Discounted'), true],
            'bestselling' => [__('Best selling'), true],
            'rated' => [__('Top rated'), true],
            'popular' => [__('Most visits'), false],
        ];
        foreach ($tabSources as $tabKey => [$tabLabel, $tabDefault]) {
            if ((bool) $opt('tab_' . $tabKey, $tabDefault)) {
                $tabProducts = $fetch($tabKey);
                if ($tabProducts->isNotEmpty()) {
                    $tabs[$tabKey] = ['label' => $tabLabel, 'products' => $tabProducts];
                }
            }
        }
        $products = collect($tabs)->pluck('products')->flatten();
    } else {
        $products = $fetch($source, true);
    }
    $actionUrl = $category && $layout !== 'tabs' ? $category->webUrl() : productsUrl();
    $actionLabel = $category && $layout !== 'tabs' ? __('View all') : __('All products');
    $promo = null;
    if ($layout === 'promo') {
        $promoFile = 'upload/images/' . $data->area_name . '.' . $data->part . '.webp';
        $promoUpload = is_file(public_path($promoFile));
        $promoSize = $promoUpload ? (@getimagesize(public_path($promoFile)) ?: [1200, 1200]) : [1920, 1080];
        $promo = [
            'title' => $opt('promo_title', __('Special offers')),
            'text' => $opt('promo_text', __('Hand-picked products at better prices, for a limited time.')),
            'label' => $opt('promo_label', __('Shop now')),
            'url' => filled($opt('promo_url')) ? $opt('promo_url') : $actionUrl,
            'image' => (bool) $opt('promo_image', true) ? ($promoUpload ? asset($promoFile) : asset('assets/sample/hero-studio.webp')) : null,
            'sample' => !$promoUpload,
            'width' => $promoSize[0],
            'height' => $promoSize[1],
        ];
    }
    $showEmpty = $products->isEmpty() && $layout !== 'promo';
    $hasCatalog = $showEmpty && \App\Models\Product::where('status', 1)->exists();
@endphp
<x-ui.section :data="$data" class="ProductShelf ProductShelf--{{ $layout }}" :variant="$variant">
    <x-ui.heading class="ProductShelf__head" :title="$title" :subtitle="$subtitle" :action-url="$actionUrl" :action-label="$actionLabel"/>
    @if($showEmpty)
        <x-ui.empty class="ProductShelf__empty" icon="ri-shopping-bag-3-line" :message="__('No products yet')">
            @if($hasCatalog && $source !== 'latest')
                <a href="{{ productsUrl() }}" class="x-link">
                    {{ __('All products') }}
                    <i class="ri-arrow-left-line x-flip-ltr" aria-hidden="true"></i>
                </a>
            @endif
        </x-ui.empty>
    @elseif($layout === 'slider')
        <x-ui.slider class="ProductShelf__slider" :items="['xs' => 2, 'md' => 3, 'lg' => 4, 'xl' => $columns]"
                     :autoplay="(bool) $opt('autoplay', true)" :interval="(int) $opt('interval', 5000) ?: 5000"
                     :controls="true" :label="filled($title) ? $title : __('Products')">
            @foreach($products as $product)
                <div class="ProductShelf__slide">
                    <x-ui.product-card :product="$product"/>
                </div>
            @endforeach
        </x-ui.slider>
    @elseif($layout === 'scroller')
        <div class="ProductShelf__scroller x-scroller" data-columns="{{ $columns }}" tabindex="0" role="region"
             aria-label="{{ filled($title) ? $title : __('Products') }}">
            @foreach($products as $product)
                <div class="ProductShelf__cell">
                    <x-ui.product-card :product="$product"/>
                </div>
            @endforeach
        </div>
    @elseif($layout === 'tabs')
        @if(count($tabs) > 1)
            <div class="ProductShelf__tabs" role="tablist" aria-label="{{ filled($title) ? $title : __('Products') }}">
                @foreach($tabs as $tabKey => $tab)
                    <button type="button" class="ProductShelf__tab" role="tab" id="{{ $uid }}-tab-{{ $tabKey }}"
                            aria-controls="{{ $uid }}-panel-{{ $tabKey }}"
                            aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                            tabindex="{{ $loop->first ? '0' : '-1' }}">{{ $tab['label'] }}</button>
                @endforeach
            </div>
        @endif
        @foreach($tabs as $tabKey => $tab)
            <div class="ProductShelf__panel" id="{{ $uid }}-panel-{{ $tabKey }}"
                 @if(count($tabs) > 1) role="tabpanel" aria-labelledby="{{ $uid }}-tab-{{ $tabKey }}" @endif
                 @unless($loop->first) hidden @endunless>
                <div class="ProductShelf__grid" data-columns="{{ $columns }}">
                    @foreach($tab['products'] as $product)
                        <div class="ProductShelf__cell">
                            <x-ui.product-card :product="$product"/>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    @elseif($layout === 'promo')
        <div @class(['ProductShelf__promo-layout', 'ProductShelf__promo-layout--solo' => $products->isEmpty()]) data-columns="{{ $columns }}">
            <aside @class(['ProductShelf__promo', 'ProductShelf__promo--plain' => !$promo['image']])>
                @if($promo['image'])
                    <div @class(['ProductShelf__promo-media', 'ProductShelf__promo-media--sample' => $promo['sample']])>
                        <x-ui.image :src="$promo['image']" alt="" :width="$promo['width']" :height="$promo['height']"/>
                    </div>
                @endif
                <div class="ProductShelf__promo-body">
                    @if(filled($promo['title']))
                        <h3 class="ProductShelf__promo-title">{{ $promo['title'] }}</h3>
                    @endif
                    @if(filled($promo['text']))
                        <p class="ProductShelf__promo-text">{{ $promo['text'] }}</p>
                    @endif
                    @if(filled($promo['label']))
                        <x-ui.button :href="$promo['url']" size="sm" icon-end="ri-arrow-left-line x-flip-ltr" class="ProductShelf__promo-cta">{{ $promo['label'] }}</x-ui.button>
                    @endif
                </div>
            </aside>
            @if($products->isNotEmpty())
                <div class="ProductShelf__grid ProductShelf__grid--promo" data-columns="{{ $columns }}">
                    @foreach($products as $product)
                        <div class="ProductShelf__cell">
                            <x-ui.product-card :product="$product"/>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    @else
        <div class="ProductShelf__grid" data-columns="{{ $columns }}">
            @foreach($products as $product)
                <div class="ProductShelf__cell">
                    <x-ui.product-card :product="$product"/>
                </div>
            @endforeach
        </div>
    @endif
</x-ui.section>
