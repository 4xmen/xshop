@php
    $products = collect(getCategoryProductBySetting($data->area_name . '_' . $data->part . '_category', 12));
    $thumb = imageSizeConvertValidate('product_thumb');
    $title = partSetting($data, 'title');
@endphp
<x-ui.section :data="$data">
    @if(filled($title))
        <h2 class="x-title maryam-title">{{ $title }}</h2>
    @endif
    @if($products->isEmpty())
        <x-ui.empty icon="ri-shopping-bag-3-line" :message="__('No products yet')"/>
    @else
        <div class="maryam-row">
            @foreach($products as $product)
                <a class="maryam-item" href="{{ $product->webUrl() }}">
                    <x-ui.image :src="$product->thumbUrl()" :alt="$product->name" :width="$thumb[0]" :height="$thumb[1]"/>
                </a>
            @endforeach
        </div>
    @endif
</x-ui.section>
