@php($group = getGroupBySetting($part->area_name . '_' . $part->part.'_group'))
<section id='CurvePosts' class='CurvePosts live-setting' data-live="{{$data->area_name.'_'.$data->part}}">
    <div class="crp-band">
        <div class="{{gfx()['container']}}">

            {{-- Heading, view-all link and arrows --}}
            <div class="crp-head">
                <h2 class="crp-title">{{getSetting($part->area_name . '_' . $part->part.'_title')}}</h2>
                <div class="crp-tools">
                    @if($group)
                        <a href="{{$group->webUrl()}}" class="crp-all">
                            {{__("Find more")}}
                            <i class="ri-arrow-right-line"></i>
                        </a>
                    @endif
                    <div class="crp-arrows">
                        <button type="button" class="crp-prev" aria-label="{{__("Previous")}}">
                            <i class="ri-arrow-left-s-line"></i>
                        </button>
                        <button type="button" class="crp-next" aria-label="{{__("Next")}}">
                            <i class="ri-arrow-right-s-line"></i>
                        </button>
                    </div>
                </div>
            </div>

            {{-- Scrollable row of post cards --}}
            <div class="crp-rail">
                @foreach(getGroupPostsBySetting($part->area_name . '_' . $part->part.'_group',12) as $post)
                    <article class="crp-item">
                        <div class="crp-media">
                            <img src="{{$post->imgUrl()}}" alt="{{$post->title}}" loading="lazy">
                        </div>
                        <h3 class="crp-name">
                            <a href="{{$post->webUrl()}}">{{$post->title}}</a>
                        </h3>
                    </article>
                @endforeach
            </div>
        </div>
    </div>
</section>
