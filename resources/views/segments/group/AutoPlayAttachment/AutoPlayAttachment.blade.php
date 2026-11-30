@php
    $clipGroup = $group ?? \App\Models\Group::first();
    $clips = $clipGroup ? $clipGroup->attachs()->where('ext', 'mp4')->get() : collect();
@endphp
<x-ui.section :data="$data">
    <x-ui.heading :title="getSetting($data->area_name . '_' . $data->part . '_title')"/>
    @if($clips->isEmpty())
        <x-ui.empty icon="ri-video-line"/>
    @else
        <div class="autoplay-clip-list">
            @foreach($clips as $clip)
                <div class="autoplay-clip-item-group">
                    <a href="{{ $clip->url() }}" aria-label="{{ $clip->title ?: __('Clips') }}">
                        <video preload="none" src="{{ $clip->url() }}" poster="{{ $clipGroup->bgUrl() }}" muted playsinline></video>
                        <i class="ri-play-circle-line" aria-hidden="true"></i>
                    </a>
                </div>
            @endforeach
        </div>
    @endif
</x-ui.section>
