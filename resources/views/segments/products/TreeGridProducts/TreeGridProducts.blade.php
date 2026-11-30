@php
    $prefix = $data->area_name . '_' . $data->part . '_';
    $main = getCategoryProductBySetting($prefix . 'category');
    $boxes = [
        ['class' => 'section-second', 'badge' => partSetting($data, 'badgex'), 'products' => getCategoryProductBySetting($prefix . 'categoryx'), 'interval' => 8000],
        ['class' => 'section-third', 'badge' => partSetting($data, 'badgey'), 'products' => getCategoryProductBySetting($prefix . 'categoryy'), 'interval' => 7500],
    ];
    $image = imageSizeConvertValidate('product_image');
    $title = partSetting($data, 'title');
@endphp
<x-ui.section :data="$data">
    <div class="tree-grid">
        <div class="tree-grid-item tree-grid-item--main">
            <x-ui.heading :title="$title" size="sm"/>
            @if($main->isEmpty())
                <x-ui.empty icon="ri-shopping-bag-3-line" :message="__('No products yet')"/>
            @else
                <x-ui.slider class="section-main" :items="['xs' => 1, 'sm' => 2, 'xl' => 3]" :autoplay="true"
                             :gutter="12" :label="filled($title) ? $title : __('Products')">
                    @foreach($main as $p)
                        <div class="tree-product-box slider-content">
                            <x-ui.product-card :product="$p"/>
                        </div>
                    @endforeach
                </x-ui.slider>
            @endif
        </div>
        @foreach($boxes as $box)
            <div class="tree-grid-item tree-grid-item--{{ $loop->iteration + 1 }}">
                @if(filled($box['badge']))
                    <span class="tree-badge discount">{{ $box['badge'] }}</span>
                @endif
                @if($box['products']->isEmpty())
                    <x-ui.empty icon="ri-image-line" :message="__('No products yet')"/>
                @else
                    <x-ui.slider :class="$box['class']" :items="['xs' => 1]" :autoplay="true" :interval="$box['interval']"
                                 :nav="false" :gutter="8" :edge="48" :label="filled($box['badge']) ? $box['badge'] : __('Products')">
                        @foreach($box['products'] as $product)
                            <div class="tree-image-slide slider-content">
                                <a href="{{ $product->webUrl() }}" class="tree-image">
                                    <x-ui.image :src="$product->imgUrl()" :alt="$product->name" :width="$image[0]" :height="$image[1]"/>
                                </a>
                            </div>
                        @endforeach
                    </x-ui.slider>
                @endif
            </div>
        @endforeach
    </div>
</x-ui.section>
