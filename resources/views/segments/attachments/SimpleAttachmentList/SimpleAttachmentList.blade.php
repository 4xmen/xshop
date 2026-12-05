<section class="SimpleAttachmentList live-setting" data-live="{{$data->area_name.'_'.$data->part}}">
    @php($attachs = $data['attachs'] ?? [])
    <div class="{{gfx()['container']}}">
        @if(count($attachs) > 0)
            {{-- Title --}}
            <header class="sal-head">
                <h2 class="sal-title">{{__("Attachments")}}</h2>
                <span class="sal-count">{{number_format(count($attachs))}}</span>
            </header>

            {{-- File rows --}}
            <ul class="sal-list attach-table">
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
                    <li class="sal-row" data-kind="{{$kind[0]}}">
                        <span class="sal-icon" aria-hidden="true"><i class="{{$kind[1]}}"></i></span>
                        <div class="sal-info">
                            <span class="sal-name">
                                {{$attach->title}}
                                @if($attach->is_premium)
                                    <i class="ri-verified-badge-fill sal-premium" aria-hidden="true"></i>
                                @endif
                            </span>
                            <span class="sal-meta">
                                <b>{{$ext}}</b>
                                <span aria-hidden="true">·</span>
                                {{formatFileSize($attach->size)}}
                            </span>
                        </div>
                        <a href="{{$attach->tempUrl()}}" class="sal-dl" aria-label="{{__("Download")}} {{$attach->title}}">
                            <i class="ri-download-2-line" aria-hidden="true"></i>
                            <span>{{__("Download")}}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</section>
