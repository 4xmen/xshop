@php
    $limit = max(1, min(24, (int) partSetting($data, 'limit', 4) ?: 4));
    $layout = partSetting($data, 'layout', 'preview');
    $layout = in_array($layout, ['mosaic', 'grid'], true) ? $layout : 'preview';
    $clips = \App\Models\Clip::where('status', 1)->orderByDesc('id')->limit($limit)->get();
@endphp
<x-ui.section :data="$data" :variant="partSetting($data, 'variant', 'default')">
    <x-ui.heading :title="partSetting($data, 'title')" :action-url="$clips->isNotEmpty() ? clipsUrl() : null"/>
    @if($clips->isEmpty())
        <x-ui.empty icon="ri-film-line" :message="__('No clips yet')"/>
    @else
        <div class="autoplay-clip-list autoplay-clip-list--{{ $layout }}">
            @foreach($clips as $clip)
                <article class="autoplay-clip-item">
                    <div class="autoplay-clip-media">
                        @if($layout === 'preview' && filled($clip->fileUrl()))
                            <video src="{{ $clip->fileUrl() }}" poster="{{ $clip->imgUrl() }}"
                                   preload="metadata" playsinline muted loop disablepictureinpicture
                                   aria-hidden="true" tabindex="-1"></video>
                        @else
                            <x-ui.image :src="$clip->imgUrl()" alt="" width="640" height="360"/>
                        @endif
                        <i class="ri-play-circle-line autoplay-clip-play" aria-hidden="true"></i>
                    </div>
                    <h3 class="autoplay-clip-title">
                        <a href="{{ $clip->webUrl() }}">{{ $clip->title }}</a>
                    </h3>
                </article>
            @endforeach
        </div>
    @endif
</x-ui.section>
