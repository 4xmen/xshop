<section class='MainCategoriesSlider live-setting' data-live="{{$data->area_name.'_'.$data->part}}">
    <div class="{{gfx()['container']}}">

        {{-- Heading and arrows --}}
        <div class="mcs-head">
            <h2 class="mcs-title">{{getSetting($data->area_name.'_'.$data->part.'_title')}}</h2>
            <div class="mcs-arrows">
                <button type="button" class="mcs-prev" aria-label="{{__("Previous")}}">
                    <i class="ri-arrow-left-s-line"></i>
                </button>
                <button type="button" class="mcs-next" aria-label="{{__("Next")}}">
                    <i class="ri-arrow-right-s-line"></i>
                </button>
            </div>
        </div>

        {{-- Scrollable row of category tiles --}}
        <div class="mcs-rail">
            @foreach(getMainCategory(10) as $category)
                <article class="mcs-item">
                    <div class="mcs-media">
                        <img src="{{$category->imgUrl()}}" alt="{{$category->name}}" loading="lazy">
                    </div>
                    <div class="mcs-text">
                        <h3 class="mcs-name">
                            <a href="{{$category->webUrl()}}">{{$category->name}}</a>
                        </h3>
                        <span class="mcs-count">{{$category->products->count()}} {{__("Products")}}</span>
                    </div>
                    <span class="mcs-go" aria-hidden="true"><i class="ri-arrow-right-up-line"></i></span>
                </article>
            @endforeach
        </div>
    </div>
</section>
