@php($grp = isset($group) ? $group : \App\Models\Group::first())
@php($clips = $grp ? $grp->attachs()->where('ext','mp4')->get() : collect())
<section class="AutoPlayAttachment live-setting" data-live="{{$data->area_name.'_'.$data->part}}">
    <div class="{{gfx()['container']}}">
        @if($clips->count() > 0)
            <h2 class="apa-title">{{getSetting($data->area_name.'_'.$data->part.'_title')}}</h2>
            <ul class="autoplay-clip-list">
                @foreach($clips as $clip)
                    <li class="autoplay-clip-item-group">
                        <a class="apa-card" href="{{$clip->url()}}">
                            <span class="apa-media">
                                <video preload="none" src="{{$clip->url()}}" poster="{{$grp->bgUrl()}}"
                                       muted loop playsinline></video>
                                <span class="apa-play" aria-hidden="true"><i class="ri-play-fill"></i></span>
                            </span>
                            @if(!empty($clip->title))
                                <span class="apa-name">{{$clip->title}}</span>
                            @endif
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</section>
