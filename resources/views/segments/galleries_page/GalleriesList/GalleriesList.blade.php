@php
    $galleries = $galleries ?? collect();
    $heading = $title ?? __('Galleries list');
    $thumb = imageSizeConvertValidate('gallery_thumb');
@endphp
<x-ui.section :data="$data">
    @if(filled($heading))
        @php($hTag = pageHeading())<{{ $hTag }} class="x-title x-title--lg galleries-list-title">{{ $heading }}</{{ $hTag }}>
    @endif
    @if($galleries->isEmpty())
        <x-ui.empty icon="ri-gallery-line" :message="__('No galleries yet')"/>
    @else
        <div class="x-grid x-grid--2">
            @foreach($galleries as $gallery)
                <article class="gallrey-item">
                    <x-ui.image :src="$gallery->imgUrl()" alt="" :width="$thumb[0]" :height="$thumb[1]" class="gallrey-image"/>
                    <h2 class="gallrey-title">
                        <a href="{{ $gallery->webUrl() }}">{{ $gallery->title }}</a>
                    </h2>
                </article>
            @endforeach
        </div>
        @if($galleries instanceof \Illuminate\Contracts\Pagination\Paginator && $galleries->hasPages())
            <div class="galleries-list-pagination">
                {{ $galleries->links() }}
            </div>
        @endif
    @endif
</x-ui.section>
