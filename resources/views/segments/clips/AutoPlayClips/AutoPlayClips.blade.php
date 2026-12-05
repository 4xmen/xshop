@php($clips = \App\Models\Clip::where('status', 1)->orderByDesc('id')->limit(4)->get())
<section class="AutoPlayClips live-setting" data-live="{{$data->area_name.'_'.$data->part}}">
    <div class="{{gfx()['container']}}">
        <h2 class="apc-title">{{getSetting($data->area_name.'_'.$data->part.'_title')}}</h2>
        <div class="apc-rail">
            @foreach($clips as $clip)
                <article class="apc-item">
                    <a href="{{$clip->webUrl()}}" class="apc-link">
                        @if($clip->fileUrl())
                            <video playsinline muted loop preload="none" fetchpriority="low"
                                   src="{{$clip->fileUrl()}}" poster="{{$clip->imgUrl()}}"></video>
                        @else
                            <img src="{{$clip->imgUrl()}}" alt="" loading="lazy">
                        @endif
                        <span class="apc-play" aria-hidden="true"><i class="ri-play-fill"></i></span>
                        <h3 class="apc-name">{{$clip->title}}</h3>
                    </a>
                </article>
            @endforeach
        </div>
    </div>
</section>
