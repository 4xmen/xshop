@php
    $productFav = collect(getCategoryProductBySetting($data->area_name . '_' . $data->part, 1));
    $fav = $productFav->first();
    $favTitle = partSetting($data, 'title');
    $image = imageSizeConvertValidate('product_image');
@endphp
<x-ui.section :data="$data">
    @if($fav === null)
        <x-ui.heading :title="$favTitle" align="center"/>
        <x-ui.empty icon="ri-shopping-bag-3-line" :message="__('No products yet')"/>
    @else
        <x-ui.heading :eyebrow="$favTitle" :title="$fav->name" align="center"/>
        @php($metas = $fav->fullMeta(4))
        @if(!empty($metas))
            <ul class="fav-metas">
                @foreach($metas as $meta)
                    <li class="fav-meta">
                        @if(filled($meta['data']['icon'] ?? null))
                            <i class="{{ $meta['data']['icon'] }}" aria-hidden="true"></i>
                        @endif
                        <h3 class="fav-meta-label">{{ $meta['data']['label'] ?? '' }}</h3>
                        <div class="fav-meta-value">{!! $meta['human_value'] ?? '' !!}</div>
                    </li>
                @endforeach
            </ul>
        @endif
        <a href="{{ $fav->webUrl() }}" class="fav-image">
            <x-ui.image :src="$fav->originalOptimizedImageUrl()" :alt="$fav->name" :width="$image[0]" :height="$image[1]"/>
        </a>
    @endif
</x-ui.section>
