<section class="GridClips live-setting" data-live="{{$data->area_name.'_'.$data->part}}">
    <div class="{{gfx()['container']}}">
        <div class="gcl-grid">
            @foreach(\App\Models\Clip::where('status', 1)->orderByDesc('id')->limit(4)->get() as $clip)
                <a href="{{$clip->webUrl()}}" class="gcl-item">
                    <img src="{{$clip->imgUrl()}}" alt="" loading="lazy">
                    <span class="gcl-badge" aria-hidden="true"><i class="ri-play-fill"></i></span>
                    <h3 class="gcl-name">{{$clip->title}}</h3>
                </a>
            @endforeach
        </div>
    </div>
</section>
