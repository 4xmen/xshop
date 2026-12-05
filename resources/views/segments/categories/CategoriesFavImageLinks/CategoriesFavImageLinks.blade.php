<section class='CategoriesFavImageLinks live-setting' data-live="{{$data->area_name.'_'.$data->part}}">
    <div class="{{gfx()['container']}}">

        {{-- Heading and arrows --}}
        <div class="cf-head">
            <h2 class="cf-title">{{getSetting($data->area_name.'_'.$data->part.'_title')}}</h2>
            <div class="cf-arrows">
                <button type="button" class="cf-prev" aria-label="{{__("Previous")}}">
                    <i class="ri-arrow-left-s-line"></i>
                </button>
                <button type="button" class="cf-next" aria-label="{{__("Next")}}">
                    <i class="ri-arrow-right-s-line"></i>
                </button>
            </div>
        </div>

        {{-- Scrollable row of logos --}}
        <div class="cf-rail">
            @foreach(getCategorySubCatsBySetting($data->area_name.'_'.$data->part.'_category',8) as $category)
                <a href="{{$category->webUrl()}}" class="cf-item" title="{{$category->name}}">
                    <span class="cf-logo">
                        <img src="{{$category->imgUrl()}}" alt="{{$category->name}}" loading="lazy">
                    </span>
                    <span class="cf-name">{{$category->name}}</span>
                </a>
            @endforeach
        </div>
    </div>
</section>
