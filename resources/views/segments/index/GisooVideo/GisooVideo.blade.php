@php
    $file = 'upload/media/' . $data->area_name . '.' . $data->part . '.mp4';
    $video = is_file(public_path($file)) ? asset($file) : null;
@endphp
<x-ui.section :data="$data" spacing="flush" :container="$video ? false : true">
    @if($video)
        <div class="gisoo-stage">
            <video class="gisoo-video" src="{{ $video }}" autoplay muted loop playsinline preload="metadata"
                   aria-hidden="true" tabindex="-1"></video>
        </div>
    @else
        <x-ui.empty class="gisoo-empty" icon="ri-film-line" :message="__('No video yet')"/>
    @endif
</x-ui.section>
