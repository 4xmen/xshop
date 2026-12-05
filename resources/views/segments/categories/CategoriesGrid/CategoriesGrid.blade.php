<section class='CategoriesGrid live-setting' data-live="{{$data->area_name.'_'.$data->part}}">
    <div class="{{gfx()['container']}}">

        {{-- Heading --}}
        <h2 class="cg-title">{{getSetting($data->area_name.'_'.$data->part.'_title')}}</h2>

        {{-- Category cards --}}
        <div class="cg-grid">
            @foreach(getCategorySubCatsBySetting($data->area_name.'_'.$data->part.'_category',getSetting($data->area_name.'_'.$data->part.'_limit') ?: 4) as $category)
                <a href="{{$category->webUrl()}}" class="cg-item">
                    <span class="cg-media">
                        <img src="{{$category->imgUrl()}}" alt="{{$category->name}}" loading="lazy">
                    </span>
                    <span class="cg-name">
                        {{$category->name}}
                        <i class="ri-arrow-right-line" aria-hidden="true"></i>
                    </span>
                </a>
            @endforeach
        </div>
    </div>
</section>
