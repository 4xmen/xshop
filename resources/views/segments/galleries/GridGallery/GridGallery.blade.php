@php
    $limit = max(1, min(12, (int) partSetting($data, 'limit', 3) ?: 3));
    $layout = partSetting($data, 'layout', 'grid') === 'scroller' ? 'scroller' : 'grid';
    $galleries = \App\Models\Gallery::where('status', 1)->orderBy('id')->limit($limit)->get();
    $thumb = imageSizeConvertValidate('gallery_thumb');
@endphp
<x-ui.section :data="$data" :variant="partSetting($data, 'variant', 'default')">
    <x-ui.heading :title="partSetting($data, 'title')" :action-url="$galleries->isNotEmpty() ? gallariesUrl() : null"/>
    @if($galleries->isEmpty())
        <x-ui.empty icon="ri-gallery-line" :message="__('No galleries yet')"/>
    @else
        <div @class(['gallery-grid-list', 'x-scroller' => $layout === 'scroller', 'gallery-grid-list--grid' => $layout === 'grid'])
             style="--gallery-grid-count: {{ min(6, $galleries->count()) }}">
            @foreach($galleries as $gallery)
                <article class="gallery-grid">
                    <x-ui.image :src="$gallery->imgUrl()" alt="" :width="$thumb[0]" :height="$thumb[1]" class="gallery-grid-image"/>
                    <h3 class="gallery-grid-title">
                        <a href="{{ $gallery->webUrl() }}">{{ $gallery->title }}</a>
                    </h3>
                </article>
            @endforeach
        </div>
    @endif
</x-ui.section>
