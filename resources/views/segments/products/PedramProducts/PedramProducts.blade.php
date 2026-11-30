@php
    $categories = collect(getCategorySubCatsBySetting($data->area_name . '_' . $data->part . '_category'));
    $uid = 'pedi-' . $data->id;
    $decor = [];
    foreach (['right-img' => '2', 'left-img' => '1'] as $decorClass => $decorIndex) {
        $decorFile = 'upload/images/' . $data->area_name . '.' . $data->part . $decorIndex . '.png';
        if (is_file(public_path($decorFile))) {
            $decorSize = @getimagesize(public_path($decorFile)) ?: [240, 240];
            $decor[$decorClass] = [asset($decorFile), $decorSize[0], $decorSize[1]];
        }
    }
@endphp
<x-ui.section :data="$data" :container="false" spacing="flush">
    <svg class="pedi-wave pedi-wave--top" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100" preserveAspectRatio="none" aria-hidden="true" focusable="false">
        <path d="M194,99c186.7,0.7,305-78.3,306-97.2c1,18.9,119.3,97.9,306,97.2c114.3-0.3,194,0.3,194,0.3s0-91.7,0-100c0,0,0,0,0-0 L0,0v99.3C0,99.3,79.7,98.7,194,99z"></path>
    </svg>
    @foreach($decor as $decorClass => [$decorSrc, $decorWidth, $decorHeight])
        <x-ui.image :src="$decorSrc" alt="" :width="$decorWidth" :height="$decorHeight" class="pedi-decor {{ $decorClass }}"/>
    @endforeach
    <div class="pedi-body">
        <div class="{{ gfx()['container'] ?? 'container' }}">
            <x-ui.heading :title="partSetting($data, 'title')" align="center"/>
            <div class="content2">
                @if($categories->isEmpty())
                    <x-ui.empty icon="ri-folder-3-line" :message="__('No categories yet')"/>
                @else
                    <div class="pedi-tab-control" role="tablist">
                        @foreach($categories as $cat)
                            <button type="button" role="tab" id="{{ $uid }}-tab-{{ $cat->id }}"
                                    aria-controls="{{ $uid }}-panel-{{ $cat->id }}"
                                    aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                                    tabindex="{{ $loop->first ? '0' : '-1' }}"
                                    data-id=".cat{{ $cat->id }}" @class(['active' => $loop->first])>
                                {{ $cat->name }}
                            </button>
                        @endforeach
                    </div>
                    @foreach($categories as $cat)
                        @php($products = $cat->products()->where('status', 1)->orderByDesc('id')->limit(6)->get())
                        <div id="{{ $uid }}-panel-{{ $cat->id }}" role="tabpanel" aria-labelledby="{{ $uid }}-tab-{{ $cat->id }}"
                             @class(['pedi-tab', 'cat' . $cat->id, 'active' => $loop->first]) @unless($loop->first) hidden @endunless>
                            @if($products->isEmpty())
                                <x-ui.empty icon="ri-shopping-bag-3-line" :message="__('No products yet')"/>
                            @else
                                <div class="x-grid x-grid--2">
                                    @foreach($products as $product)
                                        <a class="pedi-product" href="{{ $product->webUrl() }}">
                                            <x-ui.image :src="$product->thumbUrl()" :alt="$product->name" width="100" height="100"/>
                                            <span class="pedi-product__text">
                                                <span class="pedi-product__name">{{ $product->name }}</span>
                                                @if(filled($product->excerpt))
                                                    <span class="pedi-product__excerpt">{{ \Illuminate\Support\Str::limit($product->excerpt) }}</span>
                                                @endif
                                            </span>
                                            <span class="price">{{ $product->getPrice() }}</span>
                                        </a>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>
    <svg class="pedi-wave pedi-wave--bottom" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 200" preserveAspectRatio="none" aria-hidden="true" focusable="false">
        <path d="M 0,0 H 1000 V 200 C 1000,200 457.30891,69.618505 188.97638,113.38583 120.58681,124.54075 0,200 0,200 Z"></path>
    </svg>
</x-ui.section>
