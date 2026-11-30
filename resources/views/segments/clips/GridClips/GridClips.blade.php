@php
    $clips = \App\Models\Clip::where('status', 1)->orderByDesc('id')->limit(4)->get();
@endphp
<x-ui.section :data="$data">
    @if($clips->isEmpty())
        <x-ui.empty icon="ri-film-line" :message="__('No clips yet')"/>
    @else
        <div class="grid-video-container">
            @foreach($clips as $clip)
                <article class="grid-clip-item">
                    <x-ui.image :src="$clip->imgUrl()" alt="" width="640" height="360" class="grid-clip-image"/>
                    <i class="ri-file-video-line grid-clip-icon" aria-hidden="true"></i>
                    <h3 class="grid-clip-title">
                        <a href="{{ $clip->webUrl() }}">{{ $clip->title }}</a>
                    </h3>
                </article>
            @endforeach
        </div>
    @endif
</x-ui.section>
