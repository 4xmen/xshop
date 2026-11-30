@php
    $gallery = $gallery ?? null;
    $images = $gallery?->images ?? collect();
    $first = $images->first();
    $thumb = imageSizeConvertValidate('gallery_thumb');
@endphp
<x-ui.section :data="$data" id="AparatGallery" :container="false" spacing="flush">
    @if(!$first)
        <div class="{{ gfx()['container'] ?? 'container' }} aparat-empty">
            <x-ui.empty icon="ri-image-line" :message="__('No images yet')"/>
        </div>
    @else
        <x-ui.image :src="$first->imgOriginalUrl()" :alt="$first->title ?: $gallery->title" id="aparat-main-image"
                    width="1920" height="1080" :lazy="false"/>
        <div class="aparat-list">
            @foreach($images as $image)
                <div class="aparat-item">
                    <a class="gallery-image aparat-link" href="{{ $image->imgOriginalUrl() }}"
                       @if($loop->first) aria-current="true" @endif>
                        <x-ui.image :src="$image->imgurl()" :alt="$image->title" :title="$image->title"
                                    :width="$thumb[0]" :height="$thumb[1]" class="img-fluid"/>
                    </a>
                </div>
            @endforeach
        </div>
    @endif
</x-ui.section>
