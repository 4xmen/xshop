@php
    $gallery = $gallery ?? null;
    $images = $gallery?->images ?? collect();
    $layout = partSetting($data, 'layout', 'grid');
    $layout = in_array($layout, ['featured', 'showcase'], true) ? $layout : 'grid';
    $showTitle = (string) partSetting($data, 'show_title', '1') !== '0';
    $thumb = imageSizeConvertValidate('gallery_thumb');
    $first = $images->first();
@endphp
<x-ui.section :data="$data" class="gallary-grid--{{ $layout }}">
    @if($showTitle && $gallery && filled($gallery->title))
        @php($hTag = pageHeading())<{{ $hTag }} class="x-title x-title--lg gallary-grid-title">{{ $gallery->title }}</{{ $hTag }}>
    @endif
    @if($gallery && filled($gallery->description))
        <div class="x-prose gallary-grid-description">
            {!! $gallery->description !!}
        </div>
    @endif
    @if($images->isEmpty())
        <x-ui.empty icon="ri-image-line" :message="__('No images yet')"/>
    @elseif($layout === 'showcase')
        <div class="gallary-showcase">
            <a class="gallery-image glightbox gallary-showcase-main" data-gallery="{{ $gallery->slug }}"
               href="{{ $first->imgOriginalUrl() }}" aria-label="{{ $first->title ?: $gallery->title }}">
                <x-ui.image :src="$first->imgOriginalUrl()" :alt="$first->title ?: $gallery->title"
                            width="1600" height="900" :lazy="false"/>
            </a>
            @if($images->count() > 1)
                <ul class="gallary-showcase-thumbs">
                    @foreach($images as $image)
                        <li>
                            <button type="button" class="gallary-showcase-thumb" @if($loop->first) aria-current="true" @endif
                                    data-src="{{ $image->imgOriginalUrl() }}" data-alt="{{ $image->title }}"
                                    aria-label="{{ $image->title ?: __('Image') . ' ' . $loop->iteration }}">
                                <x-ui.image :src="$image->imgurl()" alt="" :width="$thumb[0]" :height="$thumb[1]"/>
                            </button>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    @else
        <div class="gallary-grid-list" style="--gallary-grid-ratio: {{ $thumb[0] }} / {{ $thumb[1] }}">
            @foreach($images as $image)
                <a class="gallery-image glightbox" data-gallery="{{ $gallery->slug }}"
                   href="{{ $image->imgOriginalUrl() }}" title="{{ $image->title }}">
                    <x-ui.image :src="$image->imgurl()" :alt="$image->title ?: $gallery->title . ' ' . $loop->iteration" :title="$image->title"
                                :width="$thumb[0]" :height="$thumb[1]" class="img-fluid"/>
                </a>
            @endforeach
        </div>
    @endif
</x-ui.section>
