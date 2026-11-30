@php
    $clips = $clips ?? collect();
    $heading = $title ?? __('Video clips list');
@endphp
<x-ui.section :data="$data" class="content">
    @if(filled($heading))
        @php($hTag = pageHeading())<{{ $hTag }} class="x-title x-title--lg clip-list-title">{{ $heading }}</{{ $hTag }}>
    @endif
    @if($clips->isEmpty())
        <x-ui.empty icon="ri-film-line" :message="__('No clips yet')"/>
    @else
        <div class="x-grid x-grid--3">
            @foreach($clips as $clip)
                <article class="clip-grid-item x-card x-card--link">
                    <div class="x-card__media" style="--x-ratio: 16 / 9">
                        <x-ui.image :src="$clip->imgUrl()" alt="" width="640" height="360"/>
                        <span class="clip-grid-play" aria-hidden="true"><i class="ri-play-circle-line"></i></span>
                    </div>
                    <div class="x-card__body">
                        <h2 class="x-card__title">
                            <a href="{{ $clip->webUrl() }}">{{ $clip->title }}</a>
                        </h2>
                    </div>
                </article>
            @endforeach
        </div>
        @if($clips instanceof \Illuminate\Contracts\Pagination\Paginator && $clips->hasPages())
            <div class="clip-list-pagination">
                {{ $clips->links() }}
            </div>
        @endif
    @endif
</x-ui.section>
