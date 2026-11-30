@php
    $clip = $clip ?? null;
    $heading = $title ?? $clip?->title;
    $file = $clip?->fileUrl();
@endphp
<x-ui.section :data="$data" class="content">
    @if(filled($heading))
        @php($hTag = pageHeading())<{{ $hTag }} class="x-title x-title--lg dor-clip-title">{{ $heading }}</{{ $hTag }}>
    @endif
    @if(!$clip)
        <x-ui.empty icon="ri-film-line" :message="__('No clips yet')"/>
    @else
        @if(filled($file))
            <div class="dor-clip-player">
                <div id="video-preview-botz" class="x-media">
                    <video controls playsinline preload="metadata" src="{{ $file }}" poster="{{ $clip->imgUrl() }}"></video>
                </div>
                <mp4player asset="{{ $file }}" cover="{{ $clip->imgUrl() }}"></mp4player>
            </div>
        @else
            <div class="x-media dor-clip-cover">
                <x-ui.image :src="$clip->imgOriginalUrl()" :alt="$clip->title" width="1280" height="720" :lazy="false"/>
            </div>
        @endif
        @if(filled($clip->body))
            <div class="x-prose clip-body">
                {!! $clip->body !!}
            </div>
        @endif
    @endif
</x-ui.section>
