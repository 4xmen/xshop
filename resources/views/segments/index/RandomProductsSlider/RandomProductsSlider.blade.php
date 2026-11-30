@php
    $limit = max(1, min(20, (int) partSetting($data, 'limit', 10) ?: 10));
    $products = \App\Models\Product::where('status', 1)->inRandomOrder()->limit($limit)->get();
    $thumb = imageSizeConvertValidate('product_thumb');
    $title = partSetting($data, 'title');
@endphp
<x-ui.section :data="$data">
    <x-ui.heading :title="$title" :action-url="productsUrl()" :action-label="__('All products')"/>
    @if($products->isEmpty())
        <x-ui.empty icon="ri-shopping-bag-3-line" :message="__('No products yet')"/>
    @else
        <x-ui.slider class="random-slider" :items="['xs' => 1, 'sm' => 2, 'lg' => 3, 'xl' => 4]" autoplay :interval="5000"
                     :gutter="8" :label="$title">
            @foreach($products as $product)
                <div class="item">
                    <a class="random-item" href="{{ $product->webUrl() }}">
                        <x-ui.image :src="$product->thumbUrl()" :alt="$product->name" :width="$thumb[0]" :height="$thumb[1]"/>
                        <span class="random-name">{{ $product->name }}</span>
                    </a>
                </div>
            @endforeach
        </x-ui.slider>
    @endif
</x-ui.section>
