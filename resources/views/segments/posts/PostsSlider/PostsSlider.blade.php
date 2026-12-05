<section class='PostsSlider live-setting' data-live="{{$data->area_name.'_'.$data->part}}">
    <div class="{{gfx()['container']}}">

        {{-- Heading and arrows --}}
        <div class="pst-head">
            <h2 class="pst-title">{{getSetting($data->area_name.'_'.$data->part.'_title')}}</h2>
            <div class="pst-arrows">
                <button type="button" class="pst-prev" aria-label="{{__("Previous")}}">
                    <i class="ri-arrow-left-s-line"></i>
                </button>
                <button type="button" class="pst-next" aria-label="{{__("Next")}}">
                    <i class="ri-arrow-right-s-line"></i>
                </button>
            </div>
        </div>

        {{-- Scrollable row of posts --}}
        <div class="pst-rail">
            @foreach(getPostsQueryBySetting($data->area_name.'_'.$data->part.'_query',10) as $post)
                <article class="pst-item">
                    <img src="{{$post->imgUrl()}}" alt="{{$post->title}}" loading="lazy">
                    <h3 class="pst-name">
                        <a href="{{$post->webUrl()}}">{{$post->title}}</a>
                    </h3>
                </article>
            @endforeach
        </div>
    </div>
</section>
