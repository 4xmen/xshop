<section class='NoLinkImage @if(getSetting($data->area_name.'_'.$data->part.'_dark')) dark-mode @endif live-setting' data-live="{{$data->area_name.'_'.$data->part}}">
    <div class="{{gfx()['container']}}">

        {{-- Feature cards: thumbnail, title and text --}}
        <div class="nl-grid">
            @foreach(getGroupPostsBySetting($data->area_name.'_'.$data->part.'_group',5) as $post)
                <div class="nl-item">
                    <img src="{{$post->imgUrl()}}" alt="{{$post->title}}" loading="lazy">
                    <h3 class="nl-title">{{$post->title}}</h3>
                    @if($post->subtitle)
                        <p class="nl-text">{{$post->subtitle}}</p>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</section>
