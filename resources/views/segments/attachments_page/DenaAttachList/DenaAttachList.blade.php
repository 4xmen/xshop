<section class="DenaAttachList content live-setting" data-live="{{$data->area_name.'_'.$data->part}}">
    @php($note = getSetting($data->area_name.'_'.$data->part.'_title'))
    <div class="{{gfx()['container']}}">
        {{-- Title row --}}
        @if(!findArea($data->area_name)?->use_default || $note)
            <header class="dena-head">
                @if(!findArea($data->area_name)?->use_default)
                    <h1 class="dena-title">{{$title}}</h1>
                @endif
                @if($note)
                    <p class="dena-note">{{$note}}</p>
                @endif
            </header>
        @endif

        {{-- File cards --}}
        <div id="dena-list">
            @foreach($attachs as $attach)
                @php($ext = strtolower((string)$attach->ext))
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
                <article class="dena-item" data-kind="{{$kind[0]}}">
                    <span class="dena-icon" aria-hidden="true"><i class="{{$kind[1]}}"></i></span>
                    <div class="dena-body">
                        <h2 class="dena-name">
                            <a href="{{$attach->webUrl()}}">{{$attach->title}}</a>
                        </h2>
                        @if($attach->subtitle)
                            <p class="dena-text">{{$attach->subtitle}}</p>
                        @endif
                        <div class="dena-meta">
                            <span class="dena-tag">{{$ext}}</span>
                            <span class="dena-size">{{formatFileSize($attach->size)}}</span>
                            @if($attach->is_premium)
                                <i class="ri-verified-badge-fill dena-premium" aria-hidden="true"></i>
                            @endif
                        </div>
                    </div>
                    <i class="ri-arrow-right-up-line dena-go" aria-hidden="true"></i>
                </article>
            @endforeach
        </div>

        {{-- Pagination --}}
        @if($attachs->hasPages())
            <nav class="dena-pages">
                {{$attachs->withQueryString()->links()}}
            </nav>
        @endif
    </div>
</section>
