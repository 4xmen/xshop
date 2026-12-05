<section class='CurveCategories live-setting' data-live="{{$data->area_name.'_'.$data->part}}">
    <div class="{{gfx()['container']}}">

        {{-- Heading --}}
        <h2 class="cc-title">{{getSetting($data->area_name.'_'.$data->part.'_title')}}</h2>

        {{-- Scrollable row of round categories --}}
        <div class="cc-rail">
            @foreach(getCategorySubCatsBySetting($data->area_name.'_'.$data->part.'_category') as $cat)
                <a href="{{$cat->webUrl()}}" class="cc-item">
                    <span class="cc-media">
                        <img src="{{$cat->imgUrl()}}" alt="{{$cat->name}}" loading="lazy">
                    </span>
                    <span class="cc-name">{{$cat->name}}</span>
                </a>
            @endforeach
        </div>

        {{-- Arrows --}}
        <div class="cc-arrows">
            <button type="button" class="cc-prev" aria-label="{{__("Previous")}}">
                <i class="ri-arrow-left-s-line"></i>
            </button>
            <button type="button" class="cc-next" aria-label="{{__("Next")}}">
                <i class="ri-arrow-right-s-line"></i>
            </button>
        </div>
    </div>
</section>
