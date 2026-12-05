<section class='AuthorSlider live-setting' data-live="{{$data->area_name.'_'.$data->part}}">
    <div class="{{gfx()['container']}}">

        {{-- Heading and arrows --}}
        <div class="aus-head">
            <h2 class="aus-title">{{getSetting($data->area_name.'_'.$data->part.'_title')}}</h2>
            <div class="aus-arrows">
                <button type="button" class="aus-prev" aria-label="{{__("Previous")}}">
                    <i class="ri-arrow-left-s-line"></i>
                </button>
                <button type="button" class="aus-next" aria-label="{{__("Next")}}">
                    <i class="ri-arrow-right-s-line"></i>
                </button>
            </div>
        </div>

        {{-- One story per slide: photo with a text card over its edge --}}
        <div class="aus-rail">
            @foreach(getGroupPostsBySetting($data->area_name.'_'.$data->part.'_group',10) as $post)
                <article class="aus-slide">
                    <div class="aus-media">
                        <img src="{{$post->orgUrl()}}" alt="{{$post->title}}" loading="lazy">
                    </div>
                    <div class="aus-card">
                        <h3 class="aus-name">
                            <a href="{{$post->webUrl()}}">{{$post->title}}</a>
                        </h3>
                        @if(!empty($post->subtitle))
                            <p class="aus-text">{{$post->subtitle}}</p>
                        @endif
                        <span class="aus-more" aria-hidden="true">
                            {{__("Read more")}}
                            <i class="ri-arrow-right-line"></i>
                        </span>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
