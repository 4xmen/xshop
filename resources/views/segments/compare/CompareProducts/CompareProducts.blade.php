@php
    $items = collect($products ?? []);
    $thumb = imageSizeConvertValidate('product_thumb');
    $rows = [];
    $values = [];
    foreach ($items as $item) {
        foreach ($item->fullMeta() as $meta) {
            $name = $meta['data']->name;
            $rows[$name] ??= $meta['data'];
            $values[$item->id][$name] = $meta['human_value'];
        }
    }
    uasort($rows, fn ($a, $b) => $a->sort <=> $b->sort);
    $level = 1;
    $nameTag = 'h' . ($level + 1);
@endphp
<x-ui.section :data="$data" class="content" spacing="tight">
    <x-ui.heading :title="$title ?? __('Compare products')" :level="$level" size="lg" align="center"/>
    @if($items->isEmpty())
        <x-ui.empty icon="ri-scales-3-line" :message="__('There is no product to compare')">
            <x-ui.button :href="productsUrl()" variant="outline" icon="ri-store-2-line">
                {{ __('Products') }}
            </x-ui.button>
        </x-ui.empty>
    @else
        <div class="compare-scroll" role="region" aria-label="{{ __('Compare products') }}" tabindex="0">
            <table class="compare-table">
                <thead>
                    <tr>
                        <td class="compare-corner"></td>
                        @foreach($items as $product)
                            <th scope="col" class="compare-product">
                                <div class="compare">
                                    <div class="top">
                                        <x-ui.image :src="$product->thumbUrl()" :alt="$product->name"
                                                    :width="$thumb[0]" :height="$thumb[1]"/>
                                    </div>
                                    <{{ $nameTag }} class="compare-name">
                                        <a href="{{ $product->webUrl() }}">{{ $product->name }}</a>
                                    </{{ $nameTag }}>
                                    <button type="button" class="compare-btn x-btn x-btn--ghost x-btn--sm"
                                            data-slug="{{ $product->slug }}">
                                        <i class="ri-scales-3-line" aria-hidden="true"></i>
                                        {{ __('Add to/ Remove from compare list') }}
                                    </button>
                                </div>
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <th scope="row">{{ __('Price') }}</th>
                        @foreach($items as $product)
                            <td class="compare-price"><b>{{ $product->getPrice() }}</b></td>
                        @endforeach
                    </tr>
                    @foreach($rows as $name => $prop)
                        <tr>
                            <th scope="row">
                                @if(filled($prop->icon))
                                    <i class="{{ $prop->icon }}" aria-hidden="true"></i>
                                @endif
                                {{ $prop->label }}
                            </th>
                            @foreach($items as $product)
                                <td>{!! $values[$product->id][$name] ?? '<span class="compare-none">-</span>' !!}</td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td class="compare-corner"></td>
                        @foreach($items as $product)
                            <td>
                                @if($product->stock_status == 'IN_STOCK')
                                    <a href="{{ route('client.product-card-toggle',$product->slug) }}"
                                       class="add-to-card x-btn x-btn--sm x-btn--block">
                                        <i class="ri-shopping-bag-3-line" aria-hidden="true"></i>
                                        {{ __('Add to card') }}
                                    </a>
                                @else
                                    <span class="x-btn x-btn--sm x-btn--block x-btn--outline" aria-disabled="true">
                                        {{ __('Not available') }}
                                    </span>
                                @endif
                            </td>
                        @endforeach
                    </tr>
                </tfoot>
            </table>
        </div>
    @endif
</x-ui.section>
