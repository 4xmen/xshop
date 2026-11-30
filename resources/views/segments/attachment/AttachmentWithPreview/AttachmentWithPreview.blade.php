@php
    $attachment = $attachment ?? null;
@endphp
<x-ui.section :data="$data">
    @if(!$attachment)
        <x-ui.empty icon="ri-attachment-2" :message="__('No attachments yet')"/>
    @else
        @php($hTag = pageHeading())<{{ $hTag }} class="x-title x-title--lg attachment-title">{{ $attachment->title }}</{{ $hTag }}>
        @if(filled($attachment->subtitle))
            <p class="attachment-subtitle">
                <i class="ri-information-line" aria-hidden="true"></i>
                <span>{{ $attachment->subtitle }}</span>
            </p>
        @endif
        @if(filled($attachment->body))
            <div class="x-prose attachment-body">
                {!! $attachment->body !!}
            </div>
        @endif

        @if($attachment->ext == 'mp3')
            <div class="attachment-player">
                <mp3player asset="{{ $attachment->url() }}"></mp3player>
            </div>
        @endif
        @if($attachment->ext == 'mp4')
            <div class="attachment-player">
                <mp4player asset="{{ $attachment->url() }}"></mp4player>
            </div>
        @endif

        <a href="{{ $attachment->tempUrl() }}" class="x-btn x-btn--outline x-btn--lg x-btn--block attachment-download">
            <i class="ri-download-2-line" aria-hidden="true"></i>
            <span>{{ __('Download') }}</span>
            <span class="attachment-meta" dir="ltr">{{ formatFileSize($attachment->size) }} [{{ $attachment->ext }}]</span>
        </a>
    @endif
</x-ui.section>
