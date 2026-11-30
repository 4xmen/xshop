@php
    $attachs = $attachs ?? collect();
    $heading = $title ?? __('Attachments list');
    $intro = partSetting($data, 'title');
@endphp
<x-ui.section :data="$data" class="content">
    <header class="dena-head">
        @if(filled($heading))
            @php($hTag = pageHeading())<{{ $hTag }} class="x-title x-title--lg">{{ $heading }}</{{ $hTag }}>
        @endif
        @if(filled($intro))
            <p class="x-subtitle">{{ $intro }}</p>
        @endif
    </header>
    @if($attachs->isEmpty())
        <x-ui.empty icon="ri-attachment-2" :message="__('No attachments yet')"/>
    @else
        <div id="dena-list">
            @foreach($attachs as $attach)
                <article class="dena-item">
                    <div class="dena-meta">
                        <span class="dena-tag">{{ $attach->ext }}</span>
                        <span class="dena-size" dir="ltr">{{ formatFileSize($attach->size) }}</span>
                    </div>
                    <h2 class="dena-title">
                        <a href="{{ $attach->webUrl() }}">{{ $attach->title }}</a>
                    </h2>
                    @if(filled($attach->subtitle))
                        <p class="dena-subtitle">{{ $attach->subtitle }}</p>
                    @endif
                </article>
            @endforeach
        </div>
        @if($attachs instanceof \Illuminate\Contracts\Pagination\Paginator && $attachs->hasPages())
            <div class="dena-pagination">
                {{ $attachs->links() }}
            </div>
        @endif
    @endif
</x-ui.section>
