<section class="AttachmentWithPreview content live-setting" data-live="{{$data->area_name.'_'.$data->part}}">
    @php($hTag = findArea($data->area_name, $attachment)?->use_default ? 'h2' : 'h1')
    @php($ext = strtolower((string)$attachment->ext))
    @php($kind = match(true) {
        $ext == 'pdf' => ['pdf', 'ri-file-pdf-2-line'],
        in_array($ext, ['doc', 'docx', 'odt', 'rtf', 'txt']) => ['doc', 'ri-file-word-2-line'],
        in_array($ext, ['xls', 'xlsx', 'csv', 'ods']) => ['sheet', 'ri-file-excel-2-line'],
        in_array($ext, ['zip', 'rar', '7z', 'gz', 'tar']) => ['zip', 'ri-file-zip-line'],
        in_array($ext, ['mp3', 'wav', 'ogg', 'm4a', 'flac']) => ['audio', 'ri-file-music-line'],
        in_array($ext, ['mp4', 'mov', 'webm', 'mkv', 'avi']) => ['video', 'ri-file-video-line'],
        in_array($ext, ['png', 'jpg', 'jpeg', 'gif', 'svg', 'webp']) => ['image', 'ri-file-image-line'],
        default => ['file', 'ri-file-3-line'],
    })
    <div class="{{gfx()['container']}}">
        {{-- Breadcrumb --}}
        <nav aria-label="breadcrumb">
            <ol class="awp-crumbs">
                <li><a href="{{homeUrl()}}">{{config('app.name')}}</a></li>
                <li><a href="{{attachmentsUrl()}}">{{__("Attachments")}}</a></li>
                <li aria-current="page"><span>{{$attachment->title}}</span></li>
            </ol>
        </nav>

        {{-- Title --}}
        <header class="awp-head">
            <{{$hTag}} class="awp-title">{{$attachment->title}}</{{$hTag}}>
            @if($attachment->subtitle)
                <p class="awp-lead">{{$attachment->subtitle}}</p>
            @endif
        </header>

        <div class="awp-layout">
            <div class="awp-main">
                {{-- Preview --}}
                @if($ext == 'mp3')
                    <div class="awp-audio">
                        <mp3player asset="{{$attachment->url()}}"></mp3player>
                    </div>
                @elseif($ext == 'mp4')
                    <div class="awp-video">
                        <mp4player asset="{{$attachment->url()}}"></mp4player>
                    </div>
                @endif

                {{-- Body --}}
                @if(trim(strip_tags((string)$attachment->body)) != '')
                    <div class="awp-body">
                        {!! $attachment->body !!}
                    </div>
                @endif
            </div>

            {{-- File card --}}
            <aside class="awp-card" data-kind="{{$kind[0]}}">
                <div class="awp-file">
                    <span class="awp-icon" aria-hidden="true"><i class="{{$kind[1]}}"></i></span>
                    <span class="awp-spec">
                        <span class="awp-ext">{{$ext}}</span>
                        <span class="awp-size">{{__("Size")}}: {{formatFileSize($attachment->size)}}</span>
                    </span>
                    @if($attachment->is_premium)
                        <i class="ri-verified-badge-fill awp-premium" aria-hidden="true"></i>
                    @endif
                </div>
                <a href="{{$attachment->tempUrl()}}" class="awp-cta">
                    <i class="ri-download-2-line" aria-hidden="true"></i>
                    {{__("Download")}}
                </a>
            </aside>
        </div>
    </div>
</section>
